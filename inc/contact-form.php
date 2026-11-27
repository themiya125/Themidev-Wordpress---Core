<?php
/**
 * Contact form: options, spam protection and sending.
 *
 * Load it from functions.php:
 *     require_once get_theme_file_path( 'inc/contact-form.php' );
 *
 * The form posts to wp-admin/admin-post.php (action "themidev_contact").
 * - With JavaScript: main.js sends it in the background and shows the success box.
 * - Without JavaScript: the visitor is sent back to the page with ?contact=sent or ?contact=error.
 *
 * Filters:
 *   themidev_contact_options   Project types, budgets, recipient email, subject prefix.
 *   themidev_contact_rate_limit  Max messages per visitor per hour (default 5).
 *
 * Spam protection (no captcha needed for most sites):
 *   - Hidden "website" field that only bots fill in.
 *   - Signed timestamp: forms sent faster than 3 seconds are rejected.
 *   - Max 5 messages per hour from the same IP address.
 *
 * Note: on a local site (XAMPP, LocalWP) wp_mail() usually can't send. On the live site,
 * install an SMTP plugin (e.g. WP Mail SMTP) so messages reliably reach your inbox.
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

/**
 * Form choices and settings.
 *
 * @return array
 */
function themidev_contact_options() {
	return apply_filters(
		'themidev_contact_options',
		array(
			'recipient'      => get_option( 'admin_email' ),
			'subject_prefix' => '[ThemiDev] ',
			'project_types'  => array(
				__( 'Website', 'themidev' ),
				__( 'WordPress', 'themidev' ),
				__( 'E-commerce', 'themidev' ),
				__( 'Landing page', 'themidev' ),
				__( 'Other', 'themidev' ),
			),
			'budgets'        => array(
				__( 'Under $1,000', 'themidev' ),
				__( '$1,000 – $3,000', 'themidev' ),
				__( '$3,000 – $6,000', 'themidev' ),
				__( '$6,000+', 'themidev' ),
				__( 'Not sure yet', 'themidev' ),
			),
		)
	);
}

/**
 * Signed timestamp for the "too fast" check.
 *
 * @return string
 */
function themidev_contact_token() {
	$time = time();
	return $time . '.' . substr( hash_hmac( 'sha256', 'themidev_contact|' . $time, wp_salt( 'nonce' ) ), 0, 20 );
}

/**
 * Handle the form.
 */
function themidev_contact_handle() {
	$is_ajax = isset( $_POST['themidev_ajax'] );
	$back    = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$back    = remove_query_arg( 'contact', strtok( $back, '#' ) );

	$finish = function ( $ok, $message, $errors = array() ) use ( $is_ajax, $back ) {
		if ( $is_ajax ) {
			$data = array(
				'message' => $message,
				'errors'  => $errors,
			);
			if ( $ok ) {
				wp_send_json_success( $data );
			}
			wp_send_json_error( $data, 400 );
		}
		wp_safe_redirect( add_query_arg( 'contact', $ok ? 'sent' : 'error', $back ) . '#contact' );
		exit;
	};

	$generic = __( 'Sorry, your message could not be sent. Please try again or email me directly.', 'themidev' );

	// phpcs:disable WordPress.Security.NonceVerification.Missing -- public form; protected by honeypot, signed timestamp and rate limit (nonces break on cached pages).

	// 1. Honeypot: real visitors never see this field. Pretend success so bots learn nothing.
	if ( ! empty( $_POST['website'] ) ) {
		$finish( true, '' );
	}

	// 2. Signed timestamp: must be genuine and at least 3 seconds old.
	$token = isset( $_POST['cf_token'] ) ? sanitize_text_field( wp_unslash( $_POST['cf_token'] ) ) : '';
	$parts = explode( '.', $token );
	$valid = 2 === count( $parts )
		&& hash_equals( substr( hash_hmac( 'sha256', 'themidev_contact|' . (int) $parts[0], wp_salt( 'nonce' ) ), 0, 20 ), $parts[1] )
		&& ( time() - (int) $parts[0] ) >= 3;
	if ( ! $valid ) {
		$finish( false, __( 'That was a bit quick. Please wait a moment and send again.', 'themidev' ) );
	}

	// 3. Rate limit per IP address.
	$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$key   = 'themidev_cf_' . md5( $ip );
	$count = (int) get_transient( $key );
	if ( $count >= (int) apply_filters( 'themidev_contact_rate_limit', 5 ) ) {
		$finish( false, __( 'You have sent several messages already. Please try again later or email me directly.', 'themidev' ) );
	}

	// 4. Fields.
	$opts    = themidev_contact_options();
	$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
	$type    = isset( $_POST['project_type'] ) ? sanitize_text_field( wp_unslash( $_POST['project_type'] ) ) : '';
	$budget  = isset( $_POST['budget'] ) ? sanitize_text_field( wp_unslash( $_POST['budget'] ) ) : '';
	// phpcs:enable

	// Only accept the choices offered in the form.
	$type   = in_array( $type, $opts['project_types'], true ) ? $type : '';
	$budget = in_array( $budget, $opts['budgets'], true ) ? $budget : '';

	$errors = array();
	if ( mb_strlen( $name ) < 2 ) {
		$errors['name'] = __( 'Please enter your name.', 'themidev' );
	}
	if ( ! is_email( $email ) ) {
		$errors['email'] = __( 'Please enter a valid email address.', 'themidev' );
	}
	if ( mb_strlen( $message ) < 10 ) {
		$errors['message'] = __( 'Please add a few words about your project (10+ characters).', 'themidev' );
	}
	if ( $errors ) {
		$finish( false, __( 'Please check the highlighted fields.', 'themidev' ), $errors );
	}

	// 5. Send.
	$to = sanitize_email( $opts['recipient'] );
	if ( ! $to ) {
		$finish( false, $generic );
	}

	$name_line = str_replace( array( "\r", "\n" ), ' ', $name );
	$subject   = $opts['subject_prefix'] . sprintf(
		/* translators: %s: visitor name */
		__( 'New project enquiry from %s', 'themidev' ),
		$name_line
	);

	$body  = sprintf( "%s: %s\n", __( 'Name', 'themidev' ), $name_line );
	$body .= sprintf( "%s: %s\n", __( 'Email', 'themidev' ), $email );
	$body .= sprintf( "%s: %s\n", __( 'Project type', 'themidev' ), $type ? $type : '-' );
	$body .= sprintf( "%s: %s\n\n", __( 'Budget', 'themidev' ), $budget ? $budget : '-' );
	$body .= $message . "\n\n";
	$body .= sprintf( "--\n%s %s (%s)\n", __( 'Sent from', 'themidev' ), $back, wp_date( 'Y-m-d H:i' ) );

	// Commas, quotes and angle brackets would break the Reply-To header.
	$reply_name = trim( str_replace( array( ',', ';', '"', '<', '>' ), ' ', $name_line ) );
	$headers    = array( 'Reply-To: ' . $reply_name . ' <' . $email . '>' );

	if ( ! wp_mail( $to, $subject, $body, $headers ) ) {
		$finish( false, $generic );
	}

	set_transient( $key, $count + 1, HOUR_IN_SECONDS );
	$finish( true, __( 'Thanks, message received!', 'themidev' ) );
}
add_action( 'admin_post_themidev_contact', 'themidev_contact_handle' );
add_action( 'admin_post_nopriv_themidev_contact', 'themidev_contact_handle' );

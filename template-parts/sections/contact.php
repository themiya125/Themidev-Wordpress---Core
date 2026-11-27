<?php
/**
 * Front page: Contact section with a working form.
 *
 * Needs inc/contact-form.php loaded from functions.php:
 *     require_once get_theme_file_path( 'inc/contact-form.php' );
 *
 * Filters:
 *   themidev_contact_content   Eyebrow, title, text, points, email, form and success text.
 *   themidev_contact_options   Project types, budgets, recipient (see inc/contact-form.php).
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

$themidev_text = apply_filters(
	'themidev_contact_content',
	array(
		'eyebrow'       => __( 'Let\'s work together', 'themidev' ),
		'title'         => __( 'Have a project in mind? Let\'s build it together.', 'themidev' ),
		'text'          => __( 'Tell me a little about your idea. I\'ll reply within 24 hours with next steps, a rough timeline and a clear price.', 'themidev' ),
		'points'        => array(
			__( 'Free 20-minute discovery call', 'themidev' ),
			__( 'Fixed price, no hidden costs', 'themidev' ),
			__( '30 days of free support after launch', 'themidev' ),
		),
		'email_label'   => __( 'Prefer email?', 'themidev' ),
		'email'         => 'hello@themidev.com', // Shown on the page. Empty = hide.
		'submit'        => __( 'Send message', 'themidev' ),
		'note'          => __( 'I\'ll never share your details. No spam, ever.', 'themidev' ),
		'success_title' => __( 'Thanks, message received!', 'themidev' ),
		'success_text'  => __( 'I\'ll get back to you within 24 hours. In the meantime, feel free to explore the code library.', 'themidev' ),
		'reset'         => __( 'Send another message', 'themidev' ),
	)
);

$themidev_form_ready = function_exists( 'themidev_contact_handle' );
$themidev_opts       = $themidev_form_ready ? themidev_contact_options() : array(
	'project_types' => array(),
	'budgets'       => array(),
);

// Result after a non-JavaScript submit (?contact=sent / ?contact=error).
$themidev_state = isset( $_GET['contact'] ) ? sanitize_key( wp_unslash( $_GET['contact'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
$themidev_sent  = ( 'sent' === $themidev_state );

$themidev_email = ! empty( $themidev_text['email'] ) ? sanitize_email( $themidev_text['email'] ) : '';
$themidev_arrow = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>';
?>

<section class="contact" id="contact" aria-labelledby="contact-title">
	<div class="container">
		<div class="contact__panel" data-reveal>

			<!-- Left: pitch -->
			<div class="contact__content">
				<?php if ( ! empty( $themidev_text['eyebrow'] ) ) : ?>
					<span class="contact__eyebrow"><?php echo esc_html( $themidev_text['eyebrow'] ); ?></span>
				<?php endif; ?>
				<h2 class="contact__title" id="contact-title"><?php echo esc_html( $themidev_text['title'] ); ?></h2>
				<?php if ( ! empty( $themidev_text['text'] ) ) : ?>
					<p class="contact__text"><?php echo esc_html( $themidev_text['text'] ); ?></p>
				<?php endif; ?>

				<?php if ( ! empty( $themidev_text['points'] ) ) : ?>
					<ul class="contact__points">
						<?php foreach ( (array) $themidev_text['points'] as $themidev_point ) : ?>
							<li><?php echo esc_html( $themidev_point ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>

				<?php if ( $themidev_email ) : ?>
					<div class="contact__direct">
						<span class="contact__direct-label"><?php echo esc_html( $themidev_text['email_label'] ); ?></span>
						<a href="<?php echo esc_url( 'mailto:' . antispambot( $themidev_email ) ); ?>" class="contact__direct-mail"><?php echo esc_html( antispambot( $themidev_email ) ); ?></a>
					</div>
				<?php endif; ?>
			</div>

			<!-- Right: form -->
			<div class="contact__form-wrap">
				<?php
				if ( ! $themidev_form_ready ) {
					themidev_section_notice( __( 'Contact form', 'themidev' ), __( 'The form can\'t send yet. Add require_once get_theme_file_path( \'inc/contact-form.php\' ); to functions.php.', 'themidev' ) );
				}
				?>
				<form class="contact__form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" novalidate data-ajax<?php echo $themidev_sent ? ' hidden' : ''; ?>>
					<input type="hidden" name="action" value="themidev_contact">
					<input type="hidden" name="cf_token" value="<?php echo esc_attr( $themidev_form_ready ? themidev_contact_token() : '' ); ?>">
					<div class="contact__hp" aria-hidden="true">
						<label for="cf-website"><?php esc_html_e( 'Leave this field empty', 'themidev' ); ?></label>
						<input type="text" id="cf-website" name="website" tabindex="-1" autocomplete="off">
					</div>

					<p class="contact__form-error" role="alert"<?php echo ( 'error' === $themidev_state ) ? '' : ' hidden'; ?>><?php echo ( 'error' === $themidev_state ) ? esc_html__( 'Sorry, your message could not be sent. Please try again or email me directly.', 'themidev' ) : ''; ?></p>

					<div class="contact__row">
						<div class="contact__field">
							<label class="contact__label" for="cf-name"><?php esc_html_e( 'Your name', 'themidev' ); ?></label>
							<input class="contact__input" type="text" id="cf-name" name="name" autocomplete="name" placeholder="<?php esc_attr_e( 'John Smith', 'themidev' ); ?>" required aria-describedby="cf-name-error">
							<span class="contact__error" id="cf-name-error"></span>
						</div>
						<div class="contact__field">
							<label class="contact__label" for="cf-email"><?php esc_html_e( 'Email address', 'themidev' ); ?></label>
							<input class="contact__input" type="email" id="cf-email" name="email" autocomplete="email" placeholder="<?php esc_attr_e( 'john@company.com', 'themidev' ); ?>" required aria-describedby="cf-email-error">
							<span class="contact__error" id="cf-email-error"></span>
						</div>
					</div>

					<?php if ( $themidev_opts['project_types'] ) : ?>
						<fieldset class="contact__fieldset">
							<legend class="contact__label"><?php esc_html_e( 'What do you need?', 'themidev' ); ?></legend>
							<div class="contact__pills">
								<?php foreach ( array_values( $themidev_opts['project_types'] ) as $themidev_i => $themidev_type ) : ?>
									<label class="contact__pill">
										<input type="radio" name="project_type" value="<?php echo esc_attr( $themidev_type ); ?>"<?php checked( 0, $themidev_i ); ?>>
										<span><?php echo esc_html( $themidev_type ); ?></span>
									</label>
								<?php endforeach; ?>
							</div>
						</fieldset>
					<?php endif; ?>

					<?php if ( $themidev_opts['budgets'] ) : ?>
						<div class="contact__field">
							<label class="contact__label" for="cf-budget"><?php esc_html_e( 'Budget', 'themidev' ); ?> <span class="contact__optional"><?php esc_html_e( '(optional)', 'themidev' ); ?></span></label>
							<div class="contact__select">
								<select class="contact__input" id="cf-budget" name="budget">
									<option value=""><?php esc_html_e( 'Select a range', 'themidev' ); ?></option>
									<?php foreach ( $themidev_opts['budgets'] as $themidev_budget ) : ?>
										<option value="<?php echo esc_attr( $themidev_budget ); ?>"><?php echo esc_html( $themidev_budget ); ?></option>
									<?php endforeach; ?>
								</select>
							</div>
						</div>
					<?php endif; ?>

					<div class="contact__field">
						<label class="contact__label" for="cf-message"><?php esc_html_e( 'Project details', 'themidev' ); ?></label>
						<textarea class="contact__input contact__textarea" id="cf-message" name="message" rows="4" placeholder="<?php esc_attr_e( 'A few lines about your project, goals and timeline...', 'themidev' ); ?>" required aria-describedby="cf-message-error"></textarea>
						<span class="contact__error" id="cf-message-error"></span>
					</div>

					<button type="submit" class="contact__submit">
						<?php echo esc_html( $themidev_text['submit'] ); ?>
						<span class="contact__submit-arrow" aria-hidden="true"><?php echo $themidev_arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
					</button>

					<?php if ( ! empty( $themidev_text['note'] ) ) : ?>
						<p class="contact__note"><?php echo esc_html( $themidev_text['note'] ); ?></p>
					<?php endif; ?>
				</form>

				<div class="contact__success"<?php echo $themidev_sent ? '' : ' hidden'; ?> tabindex="-1">
					<span class="contact__success-icon" aria-hidden="true">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
					</span>
					<h3 class="contact__success-title"><?php echo esc_html( $themidev_text['success_title'] ); ?></h3>
					<p class="contact__success-text"><?php echo esc_html( $themidev_text['success_text'] ); ?></p>
					<button type="button" class="contact__reset"><?php echo esc_html( $themidev_text['reset'] ); ?></button>
				</div>
			</div>

		</div>
	</div>
</section>

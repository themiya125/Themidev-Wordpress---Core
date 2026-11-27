<?php
/**
 * Header helpers: phone number and icons.
 *
 * Load from functions.php:
 *     require_once get_theme_file_path( 'inc/header-helpers.php' );
 *
 * Change the number in one place:
 *     add_filter( 'themidev_phone', function () {
 *         return array( 'display' => '071 726 9006', 'tel' => '+94717269006' );
 *     } );
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

/**
 * Phone number: 'display' (shown) and 'tel' (international, used in the tel: link).
 *
 * @return array
 */
function themidev_phone() {
	$phone = apply_filters(
		'themidev_phone',
		array(
			'display' => '071 726 9006',
			'tel'     => '+94717269006',
		)
	);
	$phone['tel'] = preg_replace( '/[^0-9+]/', '', (string) $phone['tel'] );
	return $phone;
}

/**
 * Inline SVG icons used in the header.
 *
 * @param string $name search|phone.
 * @return string
 */
function themidev_header_icon( $name ) {
	$icons = array(
		'search' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"></circle><line x1="20.5" y1="20.5" x2="16.2" y2="16.2"></line></svg>',
		'phone'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>',
	);
	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

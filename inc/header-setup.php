<?php
/**
 * Header setup: menus, logo, badge field, customizer options.
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

require_once get_template_directory() . '/inc/class-themidev-header-walker.php';

/**
 * Theme supports + menu locations.
 */
function themidev_header_setup() {
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
			'unlink-homepage-logo' => false,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'themidev' ),
			'social'  => __( 'Header Social Links', 'themidev' ),
		)
	);
}
add_action( 'after_setup_theme', 'themidev_header_setup' );

/* ==========================================================
   LOGO
   ========================================================== */

/**
 * Print the header logo.
 * Uses the Customizer logo image if set, otherwise the site title
 * with the accent part (default "Dev") wrapped in a <span>.
 */
function themidev_header_logo() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}

	$name   = get_bloginfo( 'name' );
	$accent = (string) get_theme_mod( 'themidev_logo_accent', 'Dev' );
	$pos    = ( '' !== $accent ) ? strrpos( $name, $accent ) : false;

	if ( false !== $pos ) {
		$logo = esc_html( substr( $name, 0, $pos ) )
			. '<span>' . esc_html( $accent ) . '</span>'
			. esc_html( substr( $name, $pos + strlen( $accent ) ) );
	} else {
		$logo = esc_html( $name );
	}

	printf(
		'<a href="%1$s" class="header__logo" rel="home" aria-label="%2$s">%3$s</a>',
		esc_url( home_url( '/' ) ),
		/* translators: %s: site name */
		esc_attr( sprintf( __( '%s - Home', 'themidev' ), $name ) ),
		$logo // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
	);
}

/**
 * Add the .header__logo class to the core custom logo link.
 *
 * @param string $html Logo HTML.
 * @return string
 */
function themidev_custom_logo_class( $html ) {
	return str_replace( 'class="custom-logo-link"', 'class="header__logo header__logo--image custom-logo-link"', $html );
}
add_filter( 'get_custom_logo', 'themidev_custom_logo_class' );

/* ==========================================================
   MENUS
   ========================================================== */

/**
 * Fallback when no primary menu is assigned.
 * Shows a setup link to admins only, nothing to visitors.
 */
function themidev_header_menu_fallback() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	printf(
		'<ul class="header__menu"><li class="header__item"><a class="header__link" href="%1$s">%2$s</a></li></ul>',
		esc_url( admin_url( 'nav-menus.php' ) ),
		esc_html__( 'Add a menu', 'themidev' )
	);
}

/**
 * Social menu: clean <li> and add .header__social to the links.
 */
function themidev_social_menu_li_class( $classes, $item, $args ) {
	return ( isset( $args->theme_location ) && 'social' === $args->theme_location ) ? array() : $classes;
}
add_filter( 'nav_menu_css_class', 'themidev_social_menu_li_class', 10, 3 );

function themidev_social_menu_li_id( $id, $item, $args ) {
	return ( isset( $args->theme_location ) && 'social' === $args->theme_location ) ? '' : $id;
}
add_filter( 'nav_menu_item_id', 'themidev_social_menu_li_id', 10, 3 );

function themidev_social_menu_link_atts( $atts, $item, $args ) {
	if ( isset( $args->theme_location ) && 'social' === $args->theme_location ) {
		$atts['class'] = 'header__social';
		if ( empty( $atts['target'] ) ) {
			$atts['target'] = '_blank';
		}
		$atts['rel'] = 'noopener me';
	}
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'themidev_social_menu_link_atts', 10, 3 );

/* ==========================================================
   MENU ITEM "BADGE" FIELD (e.g. "New")
   ========================================================== */

/**
 * Field in Appearance → Menus.
 *
 * @param int $item_id Menu item ID.
 */
function themidev_menu_badge_field( $item_id ) {
	$badge = get_post_meta( $item_id, '_themidev_menu_badge', true );
	?>
	<p class="field-themidev-badge description description-wide">
		<label for="edit-menu-item-themidev-badge-<?php echo esc_attr( $item_id ); ?>">
			<?php esc_html_e( 'Badge text (optional, e.g. "New")', 'themidev' ); ?><br>
			<input type="text" class="widefat" maxlength="20"
				id="edit-menu-item-themidev-badge-<?php echo esc_attr( $item_id ); ?>"
				name="menu-item-themidev-badge[<?php echo esc_attr( $item_id ); ?>]"
				value="<?php echo esc_attr( $badge ); ?>">
		</label>
	</p>
	<?php
}
add_action( 'wp_nav_menu_item_custom_fields', 'themidev_menu_badge_field' );

/**
 * Save the badge field.
 *
 * @param int $menu_id         Menu ID.
 * @param int $menu_item_db_id Menu item ID.
 */
function themidev_menu_badge_save( $menu_id, $menu_item_db_id ) {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	// Core verifies this nonce on nav-menus.php; check it again here.
	if ( ! isset( $_POST['update-nav-menu-nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['update-nav-menu-nonce'] ), 'update-nav_menu' ) ) {
		return;
	}

	if ( ! isset( $_POST['menu-item-themidev-badge'][ $menu_item_db_id ] ) ) {
		return;
	}

	$badge = sanitize_text_field( wp_unslash( $_POST['menu-item-themidev-badge'][ $menu_item_db_id ] ) );

	if ( '' === $badge ) {
		delete_post_meta( $menu_item_db_id, '_themidev_menu_badge' );
	} else {
		update_post_meta( $menu_item_db_id, '_themidev_menu_badge', $badge );
	}
}
add_action( 'wp_update_nav_menu_item', 'themidev_menu_badge_save', 10, 2 );

/* ==========================================================
   CUSTOMIZER → "Header" section
   (CTA URL / label stay on your existing themidev_cta_btn_* settings)
   ========================================================== */

/**
 * Register header options.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function themidev_header_customize( $wp_customize ) {
	$wp_customize->add_section(
		'themidev_header',
		array(
			'title'    => __( 'Header', 'themidev' ),
			'priority' => 30,
		)
	);

	// Text-logo accent (shown in orange when no logo image is set).
	$wp_customize->add_setting(
		'themidev_logo_accent',
		array(
			'default'           => 'Dev',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'themidev_logo_accent',
		array(
			'label'       => __( 'Text logo accent', 'themidev' ),
			'description' => __( 'Part of the site title to highlight (used when no logo image is set).', 'themidev' ),
			'section'     => 'title_tagline',
			'type'        => 'text',
		)
	);

	// Mobile menu CTA label.
	$wp_customize->add_setting(
		'themidev_header_mobile_cta_label',
		array(
			'default'           => __( 'Start a project', 'themidev' ),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'themidev_header_mobile_cta_label',
		array(
			'label'   => __( 'Mobile menu button label', 'themidev' ),
			'section' => 'themidev_header',
			'type'    => 'text',
		)
	);

	// Contact email in mobile menu.
	$wp_customize->add_setting(
		'themidev_header_email',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_email',
		)
	);
	$wp_customize->add_control(
		'themidev_header_email',
		array(
			'label'   => __( 'Mobile menu email', 'themidev' ),
			'section' => 'themidev_header',
			'type'    => 'email',
		)
	);
}
add_action( 'customize_register', 'themidev_header_customize' );

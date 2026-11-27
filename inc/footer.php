<?php
/**
 * Footer: menu locations, walker, helpers, Customizer options, assets.
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

/* ==========================================================
   MENU LOCATIONS
   ========================================================== */

function themidev_footer_menus() {
	register_nav_menus(
		array(
			'footer-services' => __( 'Footer: Services column', 'themidev' ),
			'footer-explore'  => __( 'Footer: Explore column', 'themidev' ),
			'footer-social'   => __( 'Footer: Social links', 'themidev' ),
			'footer-legal'    => __( 'Footer: Legal links', 'themidev' ),
		)
	);
}
add_action( 'after_setup_theme', 'themidev_footer_menus' );

/* ==========================================================
   WALKER — clean <li><a class="…">Title <span class="footer__new">…</span></a></li>
   Badge: Appearance → Menus → Screen Options → tick "Description",
   then type e.g. "New" in the item's Description.
   ========================================================== */

if ( ! class_exists( 'ThemiDev_Footer_Walker' ) ) :

	class ThemiDev_Footer_Walker extends Walker_Nav_Menu {

		/**
		 * Class added to every link.
		 *
		 * @var string
		 */
		private $link_class;

		/**
		 * @param string $link_class Optional link class.
		 */
		public function __construct( $link_class = '' ) {
			$this->link_class = $link_class;
		}

		public function start_lvl( &$output, $depth = 0, $args = null ) {}

		public function end_lvl( &$output, $depth = 0, $args = null ) {}

		public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
			$item = $data_object;

			$atts = array(
				'href'         => ! empty( $item->url ) ? $item->url : '#',
				'class'        => $this->link_class,
				'target'       => ! empty( $item->target ) ? $item->target : '',
				'rel'          => '_blank' === $item->target ? 'noopener' : '',
				'aria-current' => $item->current ? 'page' : '',
			);

			$attributes = '';
			foreach ( $atts as $attr => $value ) {
				if ( '' !== $value ) {
					$value       = 'href' === $attr ? esc_url( $value ) : esc_attr( $value );
					$attributes .= ' ' . $attr . '="' . $value . '"';
				}
			}

			$title = apply_filters( 'the_title', $item->title, $item->ID );
			$badge = trim( (string) $item->description );

			$output .= '<li><a' . $attributes . '>' . esc_html( $title );
			if ( '' !== $badge ) {
				$output .= ' <span class="footer__new">' . esc_html( $badge ) . '</span>';
			}
			$output .= '</a>';
		}

		public function end_el( &$output, $data_object, $depth = 0, $args = null ) {
			$output .= '</li>';
		}
	}

endif;

/* ==========================================================
   HELPERS
   ========================================================== */

/**
 * Footer option defaults.
 *
 * @return array
 */
function themidev_footer_defaults() {
	return array(
		'news_title'      => __( 'Get new tutorials & snippets in your inbox', 'themidev' ),
		'news_sub'        => __( 'One short email a month. Unsubscribe anytime.', 'themidev' ),
		'news_action'     => '',
		'news_field'      => 'email',
		'about'           => __( 'Freelance web developer building fast, modern websites, and sharing tutorials and free code for the developer community.', 'themidev' ),
		'contact_heading' => __( 'Contact', 'themidev' ),
		'email'           => 'hello@themidev.com',
		'location'        => __( 'Working remotely, worldwide', 'themidev' ),
		'status'          => __( 'Available for new projects', 'themidev' ),
	);
}

/**
 * Footer option with default.
 *
 * @param string $key Option key (without prefix).
 * @return string
 */
function themidev_footer_mod( $key ) {
	$defaults = themidev_footer_defaults();
	$default = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';

	return (string) get_theme_mod( 'themidev_footer_' . $key, $default );
}

/**
 * Footer logo: Themi<span>Dev</span> from the site title.
 * The accent ("Dev") is the last capitalised word part of the title.
 */
function themidev_footer_logo() {
	$name   = get_bloginfo( 'name' );
	$accent = 'Dev';
	$pos    = strrpos( $name, $accent );

	if ( false !== $pos && $pos > 0 ) {
		$logo = esc_html( substr( $name, 0, $pos ) ) . '<span>' . esc_html( $accent ) . '</span>' . esc_html( substr( $name, $pos + strlen( $accent ) ) );
	} else {
		$logo = esc_html( $name );
	}

	printf(
		'<a href="%1$s" class="footer__logo" rel="home" aria-label="%2$s">%3$s</a>',
		esc_url( home_url( '/' ) ),
		/* translators: %s: site name */
		esc_attr( sprintf( __( '%s - Home', 'themidev' ), $name ) ),
		$logo // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
	);
}

/**
 * Print a footer link column. The heading is the menu's name.
 *
 * @param string $location Menu location.
 */
function themidev_footer_menu_column( $location ) {
	if ( ! has_nav_menu( $location ) ) {
		return;
	}

	$heading = wp_get_nav_menu_name( $location );
	?>
	<nav class="footer__col" aria-label="<?php echo esc_attr( $heading ); ?>">
		<h3 class="footer__heading"><?php echo esc_html( $heading ); ?></h3>
		<?php
		wp_nav_menu(
			array(
				'theme_location' => $location,
				'container'      => false,
				'menu_class'     => 'footer__links',
				'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
				'depth'          => 1,
				'walker'         => new ThemiDev_Footer_Walker(),
				'fallback_cb'    => false,
			)
		);
		?>
	</nav>
	<?php
}

/* ==========================================================
   CUSTOMIZER → Footer
   ========================================================== */

function themidev_footer_customize( $wp_customize ) {
	$wp_customize->add_section(
		'themidev_footer',
		array(
			'title'    => __( 'Footer', 'themidev' ),
			'priority' => 160,
		)
	);

	$defaults = themidev_footer_defaults();

	$fields = array(
		'news_title'      => array( __( 'Newsletter title (empty = hide newsletter)', 'themidev' ), 'text', 'sanitize_text_field' ),
		'news_sub'        => array( __( 'Newsletter subtitle', 'themidev' ), 'text', 'sanitize_text_field' ),
		'news_action'     => array( __( 'Newsletter form action URL (Mailchimp, ConvertKit…). Empty = demo mode', 'themidev' ), 'url', 'esc_url_raw' ),
		'news_field'      => array( __( 'Newsletter email field name (Mailchimp uses EMAIL)', 'themidev' ), 'text', 'sanitize_key_keep_case' ),
		'about'           => array( __( 'About text', 'themidev' ), 'textarea', 'sanitize_textarea_field' ),
		'contact_heading' => array( __( 'Contact column heading', 'themidev' ), 'text', 'sanitize_text_field' ),
		'email'           => array( __( 'Email', 'themidev' ), 'email', 'sanitize_email' ),
		'location'        => array( __( 'Location line', 'themidev' ), 'text', 'sanitize_text_field' ),
		'status'          => array( __( 'Availability line (empty = hide)', 'themidev' ), 'text', 'sanitize_text_field' ),
	);

	foreach ( $fields as $key => $field ) {
		list( $label, $type, $sanitize ) = $field;

		$wp_customize->add_setting(
			'themidev_footer_' . $key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => 'sanitize_key_keep_case' === $sanitize ? 'themidev_sanitize_field_name' : $sanitize,
			)
		);

		$wp_customize->add_control(
			'themidev_footer_' . $key,
			array(
				'label'   => $label,
				'section' => 'themidev_footer',
				'type'    => $type,
			)
		);
	}
}
add_action( 'customize_register', 'themidev_footer_customize' );

/**
 * Form field name: letters, numbers, _ and - only (keeps case for "EMAIL").
 *
 * @param string $value Value.
 * @return string
 */
function themidev_sanitize_field_name( $value ) {
	$value = preg_replace( '/[^A-Za-z0-9_\-]/', '', (string) $value );
	return '' === $value ? 'email' : $value;
}

/* ==========================================================
   ASSETS — assets/css/footer.css + assets/js/footer.js
   ========================================================== */

function themidev_footer_assets() {
	$dir = get_template_directory();
	$uri = get_template_directory_uri();

	$css = '/assets/css/footer.css';
	if ( file_exists( $dir . $css ) ) {
		wp_enqueue_style( 'themidev-footer', $uri . $css, array( 'themidev-main' ), filemtime( $dir . $css ) );
	}

	$js = '/assets/js/footer.js';
	if ( file_exists( $dir . $js ) ) {
		wp_enqueue_script( 'themidev-footer', $uri . $js, array(), filemtime( $dir . $js ), true );
		wp_localize_script(
			'themidev-footer',
			'themidevFooter',
			array(
				'invalid' => __( 'Please enter a valid email address.', 'themidev' ),
				'success' => __( 'Thanks for subscribing! Check your inbox.', 'themidev' ),
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'themidev_footer_assets', 20 );

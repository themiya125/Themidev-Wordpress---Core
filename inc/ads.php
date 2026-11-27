<?php
/**
 * Ad slot system for blog posts, blog listings and snippets (AdSense-ready).
 *
 * How it works:
 * 1. Each ad position is a widget area ("Ad: …" in Appearance → Widgets).
 * 2. Paste your AdSense <ins> code into a "Custom HTML" widget in that area.
 * 3. Turn on Customize → ThemiDev Options → Ads → "Enable ad slots".
 * Empty slots are never printed, and any post can opt out via the
 * "Disable ads on this post" checkbox.
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

/**
 * Ad positions.
 *
 * @return array
 */
function themidev_ad_slots() {
	return array(
		'ad-after-title'    => array(
			'name' => __( 'Ad: After Post Title', 'themidev' ),
			'desc' => __( 'Below the post header, above the featured image. Recommended: responsive display ad.', 'themidev' ),
		),
		'ad-in-content'     => array(
			'name' => __( 'Ad: Inside Content (1)', 'themidev' ),
			'desc' => __( 'Inserted after paragraph # set in the Customizer. Recommended: in-article ad.', 'themidev' ),
		),
		'ad-in-content-2'   => array(
			'name' => __( 'Ad: Inside Content (2)', 'themidev' ),
			'desc' => __( 'Inserted halfway through long posts only.', 'themidev' ),
		),
		'ad-after-content'  => array(
			'name' => __( 'Ad: After Post Content', 'themidev' ),
			'desc' => __( 'After the article, before the author box. Recommended: multiplex or display ad.', 'themidev' ),
		),
		'ad-sidebar'        => array(
			'name' => __( 'Ad: Sidebar (sticky)', 'themidev' ),
			'desc' => __( 'Sticky at the top of the post sidebar on desktop. Recommended: 300x600 or vertical responsive.', 'themidev' ),
		),
		'ad-snippet-code'   => array(
			'name' => __( 'Ad: Snippet – Below Code', 'themidev' ),
			'desc' => __( 'Single snippet pages, under the code panel. Recommended: 728x90 / responsive horizontal.', 'themidev' ),
		),
		'ad-blog-feed'      => array(
			'name' => __( 'Ad: Blog List – Below Posts', 'themidev' ),
			'desc' => __( 'Blog index and category/tag pages, under the post grid. Recommended: in-feed or 728x90 responsive.', 'themidev' ),
		),
		'ad-blog-sidebar'   => array(
			'name' => __( 'Ad: Blog List – Sidebar', 'themidev' ),
			'desc' => __( 'Blog index and category/tag pages, in the sidebar. Recommended: 300x250.', 'themidev' ),
		),
		'ad-snippet-sidebar' => array(
			'name' => __( 'Ad: Snippet – Sidebar', 'themidev' ),
			'desc' => __( 'Single snippet pages, in the sidebar. Recommended: 300x250.', 'themidev' ),
		),
	);
}

/**
 * Register a widget area per ad position.
 */
function themidev_register_ad_areas() {
	foreach ( themidev_ad_slots() as $id => $slot ) {
		register_sidebar(
			array(
				'id'            => $id,
				'name'          => $slot['name'],
				'description'   => $slot['desc'],
				'before_widget' => '<div class="ad-slot__unit">',
				'after_widget'  => '</div>',
				'before_title'  => '<span class="screen-reader-text">',
				'after_title'   => '</span>',
			)
		);
	}
}
add_action( 'widgets_init', 'themidev_register_ad_areas', 20 );

/**
 * Are ads allowed on the current view?
 *
 * @return bool
 */
function themidev_ads_enabled() {
	$enabled = (bool) themidev_mod( 'themidev_ads_enabled' );

	if ( $enabled ) {
		if ( is_singular( array( 'post', 'snippet' ) ) ) {
			$post_id = get_queried_object_id();
			$enabled = ! get_post_meta( $post_id, '_themidev_disable_ads', true ) && ! post_password_required( $post_id );
		} else {
			$enabled = function_exists( 'themidev_is_blog_listing' ) && themidev_is_blog_listing();
		}
	}

	/**
	 * Filter whether ads show on the current request.
	 *
	 * @param bool $enabled Enabled.
	 */
	return (bool) apply_filters( 'themidev_ads_enabled', $enabled );
}

/**
 * Build the markup for one ad slot.
 *
 * @param string $id Slot (widget area) ID.
 * @return string
 */
function themidev_get_ad_slot( $id ) {
	if ( ! themidev_ads_enabled() || ! is_active_sidebar( $id ) ) {
		return '';
	}

	ob_start();
	?>
	<aside class="ad-slot ad-slot--<?php echo esc_attr( $id ); ?>" aria-label="<?php esc_attr_e( 'Advertisement', 'themidev' ); ?>">
		<span class="ad-slot__label"><?php esc_html_e( 'Advertisement', 'themidev' ); ?></span>
		<?php dynamic_sidebar( $id ); ?>
	</aside>
	<?php
	return ob_get_clean();
}

/**
 * Echo an ad slot.
 *
 * @param string $id Slot ID.
 */
function themidev_ad_slot( $id ) {
	echo themidev_get_ad_slot( $id ); // phpcs:ignore WordPress.Security.EscapeOutput -- widget output.
}

/**
 * Insert in-content ads between paragraphs.
 *
 * @param string $content Post content.
 * @return string
 */
function themidev_insert_content_ads( $content ) {
	// In-content ads are for blog posts only (snippets have their own slots).
	if ( ! is_singular( 'post' ) || ! themidev_ads_enabled() || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}

	$ad_1 = themidev_get_ad_slot( 'ad-in-content' );
	$ad_2 = themidev_get_ad_slot( 'ad-in-content-2' );
	if ( '' === $ad_1 && '' === $ad_2 ) {
		return $content;
	}

	$closing    = '</p>';
	$parts      = explode( $closing, $content );
	$paragraphs = count( $parts ) - 1;
	$first_at   = max( 1, (int) themidev_mod( 'themidev_ads_paragraph' ) );

	// Need at least 2 paragraphs after the first ad so it never sits at the very end.
	if ( $paragraphs < $first_at + 2 ) {
		return $content;
	}

	// Second ad: halfway, only on long posts and well away from the first.
	$second_at = (int) floor( $paragraphs / 2 ) + $first_at;
	$use_2nd   = '' !== $ad_2 && $paragraphs >= 10 && $second_at < $paragraphs - 1;

	$output = '';
	foreach ( $parts as $index => $part ) {
		$output .= $part;
		if ( $index >= $paragraphs ) {
			break; // Trailing chunk after the last </p>.
		}
		$output .= $closing;
		$number  = $index + 1;

		if ( $number === $first_at && '' !== $ad_1 ) {
			$output .= $ad_1;
		} elseif ( $use_2nd && $number === $second_at ) {
			$output .= $ad_2;
		}
	}

	return $output;
}
add_filter( 'the_content', 'themidev_insert_content_ads', 20 );

/**
 * AdSense script in <head> (for site verification and Auto Ads).
 */
function themidev_adsense_head() {
	$client = themidev_mod( 'themidev_adsense_client' );
	if ( ! $client || is_admin() ) {
		return;
	}
	printf(
		'<script async src="%s" crossorigin="anonymous"></script>' . "\n",
		esc_url( 'https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=' . rawurlencode( $client ) )
	);
}
add_action( 'wp_head', 'themidev_adsense_head', 5 );

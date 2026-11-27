<?php
/**
 * Customizer settings (Appearance → Customize → ThemiDev Options).
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default values for theme mods.
 *
 * @return array
 */
function themidev_defaults() {
	return apply_filters(
		'themidev_defaults',
		array(
			'themidev_hero_eyebrow'      => __( 'Web Developer · WordPress · Front-end', 'themidev' ),
			'themidev_hero_title'        => __( 'I build fast, clean websites that grow your business.', 'themidev' ),
			'themidev_hero_text'         => __( 'Custom WordPress themes, plugins and front-end development — plus free tutorials and a growing library of ready-to-use code snippets.', 'themidev' ),
			'themidev_hero_btn1_label'   => __( 'Hire Me', 'themidev' ),
			'themidev_hero_btn1_url'     => '#contact',
			'themidev_hero_btn2_label'   => __( 'Browse Snippets', 'themidev' ),
			'themidev_hero_btn2_url'     => '',
			'themidev_stat1_number'      => '50+',
			'themidev_stat1_label'       => __( 'Projects delivered', 'themidev' ),
			'themidev_stat2_number'      => '5+',
			'themidev_stat2_label'       => __( 'Years experience', 'themidev' ),
			'themidev_stat3_number'      => '100+',
			'themidev_stat3_label'       => __( 'Code snippets', 'themidev' ),
			'themidev_stat4_number'      => '30+',
			'themidev_stat4_label'       => __( 'Happy clients', 'themidev' ),
			'themidev_cta_title'         => __( 'Have a project in mind?', 'themidev' ),
			'themidev_cta_text'          => __( 'Let\'s talk about your website, theme or plugin idea.', 'themidev' ),
			'themidev_cta_btn_label'     => __( 'Start a Project', 'themidev' ),
			'themidev_cta_btn_url'       => '',
			'themidev_footer_about'      => __( 'ThemiDev — web development services, tutorials and a free code library for developers.', 'themidev' ),
			'themidev_footer_copy'       => '',
			'themidev_ads_enabled'       => false,
			'themidev_ads_paragraph'     => 3,
			'themidev_adsense_client'    => '',
			'themidev_news_action'       => '',
			'themidev_news_field'        => 'email',
			'themidev_news_title'        => __( 'Get new tutorials first', 'themidev' ),
			'themidev_news_text'         => __( 'One short email a month with new tutorials and snippets.', 'themidev' ),
			'themidev_social_github'     => '',
			'themidev_social_linkedin'   => '',
			'themidev_social_x'          => '',
			'themidev_social_mail'       => '',
		)
	);
}

/**
 * Get a theme mod with its default.
 *
 * @param string $key Setting key.
 * @return mixed
 */
function themidev_mod( $key ) {
	$defaults = themidev_defaults();
	return get_theme_mod( $key, $defaults[ $key ] ?? '' );
}

/**
 * Register panels, sections, settings.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function themidev_customize_register( $wp_customize ) {
	$defaults = themidev_defaults();

	$wp_customize->add_panel(
		'themidev_panel',
		array(
			'title'    => __( 'ThemiDev Options', 'themidev' ),
			'priority' => 30,
		)
	);

	$sections = array(
		'themidev_hero'   => __( 'Homepage: Hero', 'themidev' ),
		'themidev_stats'  => __( 'Homepage: Stats', 'themidev' ),
		'themidev_cta'    => __( 'Call to Action', 'themidev' ),
		'themidev_footer' => __( 'Footer', 'themidev' ),
		'themidev_social' => __( 'Social Links', 'themidev' ),
		'themidev_news'   => __( 'Newsletter', 'themidev' ),
		'themidev_ads'    => __( 'Ads (AdSense)', 'themidev' ),
	);
	foreach ( $sections as $id => $title ) {
		$wp_customize->add_section(
			$id,
			array(
				'title' => $title,
				'panel' => 'themidev_panel',
			)
		);
	}

	// [ setting, section, label, control type, sanitize ].
	$fields = array(
		array( 'themidev_hero_eyebrow', 'themidev_hero', __( 'Eyebrow text', 'themidev' ), 'text', 'sanitize_text_field' ),
		array( 'themidev_hero_title', 'themidev_hero', __( 'Heading', 'themidev' ), 'textarea', 'sanitize_text_field' ),
		array( 'themidev_hero_text', 'themidev_hero', __( 'Intro text', 'themidev' ), 'textarea', 'sanitize_textarea_field' ),
		array( 'themidev_hero_btn1_label', 'themidev_hero', __( 'Primary button label', 'themidev' ), 'text', 'sanitize_text_field' ),
		array( 'themidev_hero_btn1_url', 'themidev_hero', __( 'Primary button URL', 'themidev' ), 'text', 'esc_url_raw' ),
		array( 'themidev_hero_btn2_label', 'themidev_hero', __( 'Secondary button label', 'themidev' ), 'text', 'sanitize_text_field' ),
		array( 'themidev_hero_btn2_url', 'themidev_hero', __( 'Secondary button URL (empty = Code Library)', 'themidev' ), 'text', 'esc_url_raw' ),
		array( 'themidev_cta_title', 'themidev_cta', __( 'Heading', 'themidev' ), 'text', 'sanitize_text_field' ),
		array( 'themidev_cta_text', 'themidev_cta', __( 'Text', 'themidev' ), 'textarea', 'sanitize_textarea_field' ),
		array( 'themidev_cta_btn_label', 'themidev_cta', __( 'Button label', 'themidev' ), 'text', 'sanitize_text_field' ),
		array( 'themidev_cta_btn_url', 'themidev_cta', __( 'Button URL (e.g. contact page or mailto:)', 'themidev' ), 'text', 'esc_url_raw' ),
		array( 'themidev_footer_about', 'themidev_footer', __( 'About text', 'themidev' ), 'textarea', 'sanitize_textarea_field' ),
		array( 'themidev_footer_copy', 'themidev_footer', __( 'Copyright text (empty = automatic)', 'themidev' ), 'text', 'sanitize_text_field' ),
		array( 'themidev_news_action', 'themidev_news', __( 'Form action URL from your provider (Mailchimp, MailerLite, ConvertKit…). Empty = box hidden.', 'themidev' ), 'url', 'esc_url_raw' ),
		array( 'themidev_news_field', 'themidev_news', __( 'Email field name (e.g. EMAIL for Mailchimp)', 'themidev' ), 'text', 'sanitize_text_field' ),
		array( 'themidev_news_title', 'themidev_news', __( 'Box title', 'themidev' ), 'text', 'sanitize_text_field' ),
		array( 'themidev_news_text', 'themidev_news', __( 'Box text', 'themidev' ), 'textarea', 'sanitize_textarea_field' ),
		array( 'themidev_social_github', 'themidev_social', __( 'GitHub URL', 'themidev' ), 'url', 'esc_url_raw' ),
		array( 'themidev_social_linkedin', 'themidev_social', __( 'LinkedIn URL', 'themidev' ), 'url', 'esc_url_raw' ),
		array( 'themidev_social_x', 'themidev_social', __( 'X / Twitter URL', 'themidev' ), 'url', 'esc_url_raw' ),
		array( 'themidev_social_mail', 'themidev_social', __( 'Email address', 'themidev' ), 'email', 'sanitize_email' ),
	);

	for ( $i = 1; $i <= 4; $i++ ) {
		/* translators: %d: stat number */
		$fields[] = array( "themidev_stat{$i}_number", 'themidev_stats', sprintf( __( 'Stat %d number', 'themidev' ), $i ), 'text', 'sanitize_text_field' );
		/* translators: %d: stat number */
		$fields[] = array( "themidev_stat{$i}_label", 'themidev_stats', sprintf( __( 'Stat %d label', 'themidev' ), $i ), 'text', 'sanitize_text_field' );
	}

	foreach ( $fields as $field ) {
		list( $setting, $section, $label, $type, $sanitize ) = $field;
		$wp_customize->add_setting(
			$setting,
			array(
				'default'           => $defaults[ $setting ],
				'sanitize_callback' => $sanitize,
			)
		);
		$wp_customize->add_control(
			$setting,
			array(
				'label'   => $label,
				'section' => $section,
				'type'    => $type,
			)
		);
	}

	// Ads.
	$wp_customize->add_setting(
		'themidev_ads_enabled',
		array(
			'default'           => false,
			'sanitize_callback' => 'rest_sanitize_boolean',
		)
	);
	$wp_customize->add_control(
		'themidev_ads_enabled',
		array(
			'label'       => __( 'Enable ad slots (blog posts, blog listings and snippets)', 'themidev' ),
			'description' => __( 'Add your AdSense code to the "Ad: …" widget areas (Appearance → Widgets → Custom HTML). Slots without a widget are never printed.', 'themidev' ),
			'section'     => 'themidev_ads',
			'type'        => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'themidev_ads_paragraph',
		array(
			'default'           => 3,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		'themidev_ads_paragraph',
		array(
			'label'       => __( 'In-content ad after paragraph #', 'themidev' ),
			'description' => __( 'A second in-content ad is added halfway through long posts.', 'themidev' ),
			'section'     => 'themidev_ads',
			'type'        => 'number',
			'input_attrs' => array(
				'min' => 1,
				'max' => 10,
			),
		)
	);

	$wp_customize->add_setting(
		'themidev_adsense_client',
		array(
			'default'           => '',
			'sanitize_callback' => 'themidev_sanitize_adsense_client',
		)
	);
	$wp_customize->add_control(
		'themidev_adsense_client',
		array(
			'label'       => __( 'AdSense publisher ID (optional)', 'themidev' ),
			'description' => __( 'e.g. ca-pub-1234567890123456. Loads the AdSense script in <head> for site verification and Auto Ads.', 'themidev' ),
			'section'     => 'themidev_ads',
			'type'        => 'text',
		)
	);
}
add_action( 'customize_register', 'themidev_customize_register' );

/**
 * Only allow a valid AdSense publisher ID.
 *
 * @param string $value Input.
 * @return string
 */
function themidev_sanitize_adsense_client( $value ) {
	$value = trim( (string) $value );
	return preg_match( '/^ca-pub-\d{10,20}$/', $value ) ? $value : '';
}

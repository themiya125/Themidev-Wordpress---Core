<?php
/**
 * Per-post display options (native meta box, no ACF).
 * - Disable ads on this post
 * - Hide featured image on the single view
 * - Posts only: tutorial level, related Code Library snippet
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

/**
 * Option keys (underscore prefix = hidden from the Custom Fields panel).
 *
 * @return array
 */
function themidev_post_option_keys() {
	return array(
		'_themidev_disable_ads'   => __( 'Disable ads on this post', 'themidev' ),
		'_themidev_hide_featured' => __( 'Hide featured image on post page', 'themidev' ),
	);
}

/**
 * Post types that get the display options box.
 *
 * @return array
 */
function themidev_post_option_types() {
	return array( 'post', 'snippet' );
}

/**
 * Register meta for REST / block editor.
 */
function themidev_register_post_options() {
	foreach ( themidev_post_option_types() as $type ) {
		foreach ( array_keys( themidev_post_option_keys() ) as $key ) {
			register_post_meta(
				$type,
				$key,
				array(
					'type'              => 'boolean',
					'single'            => true,
					'default'           => false,
					'show_in_rest'      => true,
					'sanitize_callback' => 'rest_sanitize_boolean',
					'auth_callback'     => function ( $allowed, $meta_key, $post_id ) {
						return current_user_can( 'edit_post', $post_id );
					},
				)
			);
		}
	}
}
add_action( 'init', 'themidev_register_post_options', 20 );

/**
 * Post-only meta: tutorial level + related snippet.
 */
function themidev_register_post_extra_meta() {
	$auth = function ( $allowed, $meta_key, $post_id ) {
		return current_user_can( 'edit_post', $post_id );
	};
	register_post_meta(
		'post',
		'_themidev_level',
		array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => 'sanitize_key',
			'auth_callback'     => $auth,
		)
	);
	register_post_meta(
		'post',
		'_themidev_snippet_id',
		array(
			'type'              => 'integer',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => 'absint',
			'auth_callback'     => $auth,
		)
	);
}
add_action( 'init', 'themidev_register_post_extra_meta', 20 );

/**
 * Add the meta box.
 */
function themidev_add_post_options_box() {
	add_meta_box(
		'themidev_post_options',
		__( 'ThemiDev Display Options', 'themidev' ),
		'themidev_render_post_options_box',
		themidev_post_option_types(),
		'side',
		'default'
	);
}
add_action( 'add_meta_boxes', 'themidev_add_post_options_box' );

/**
 * Meta box markup.
 *
 * @param WP_Post $post Post.
 */
function themidev_render_post_options_box( $post ) {
	wp_nonce_field( 'themidev_post_options_save', 'themidev_post_options_nonce' );
	foreach ( themidev_post_option_keys() as $key => $label ) {
		printf(
			'<p><label><input type="checkbox" name="%1$s" value="1" %2$s> %3$s</label></p>',
			esc_attr( $key ),
			checked( (bool) get_post_meta( $post->ID, $key, true ), true, false ),
			esc_html( $label )
		);
	}

	if ( 'post' !== $post->post_type ) {
		return;
	}

	$level = (string) get_post_meta( $post->ID, '_themidev_level', true );
	echo '<p><label for="themidev_level"><strong>' . esc_html__( 'Tutorial level', 'themidev' ) . '</strong></label><br>';
	echo '<select id="themidev_level" name="_themidev_level" style="width:100%">';
	echo '<option value="">' . esc_html__( '— Not shown —', 'themidev' ) . '</option>';
	foreach ( themidev_post_levels() as $value => $label ) {
		printf( '<option value="%1$s" %2$s>%3$s</option>', esc_attr( $value ), selected( $level, $value, false ), esc_html( $label ) );
	}
	echo '</select></p>';

	$snippet = (int) get_post_meta( $post->ID, '_themidev_snippet_id', true );
	printf(
		'<p><label for="themidev_snippet_id"><strong>%1$s</strong></label><br><input type="number" min="0" id="themidev_snippet_id" name="_themidev_snippet_id" value="%2$s" style="width:100%%"><span class="description">%3$s</span></p>',
		esc_html__( 'Related snippet ID', 'themidev' ),
		esc_attr( $snippet ? $snippet : '' ),
		esc_html__( 'Shows a "Get the code" box linking to this Code Library snippet (the ID is in the Snippets list).', 'themidev' )
	);
}

/**
 * Tutorial levels for posts.
 *
 * @return array
 */
function themidev_post_levels() {
	return array(
		'beginner'     => __( 'Beginner', 'themidev' ),
		'intermediate' => __( 'Intermediate', 'themidev' ),
		'advanced'     => __( 'Advanced', 'themidev' ),
	);
}

/**
 * Save handler.
 *
 * @param int $post_id Post ID.
 */
function themidev_save_post_options( $post_id ) {
	if ( ! isset( $_POST['themidev_post_options_nonce'] )
		|| ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['themidev_post_options_nonce'] ) ), 'themidev_post_options_save' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	foreach ( array_keys( themidev_post_option_keys() ) as $key ) {
		if ( ! empty( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, $key, true );
		} else {
			delete_post_meta( $post_id, $key );
		}
	}

	if ( 'post' !== get_post_type( $post_id ) ) {
		return;
	}

	$level = isset( $_POST['_themidev_level'] ) ? sanitize_key( wp_unslash( $_POST['_themidev_level'] ) ) : '';
	if ( isset( themidev_post_levels()[ $level ] ) ) {
		update_post_meta( $post_id, '_themidev_level', $level );
	} else {
		delete_post_meta( $post_id, '_themidev_level' );
	}

	$snippet = isset( $_POST['_themidev_snippet_id'] ) ? absint( $_POST['_themidev_snippet_id'] ) : 0;
	if ( $snippet && 'snippet' === get_post_type( $snippet ) ) {
		update_post_meta( $post_id, '_themidev_snippet_id', $snippet );
	} else {
		delete_post_meta( $post_id, '_themidev_snippet_id' );
	}
}
add_action( 'save_post_post', 'themidev_save_post_options' );
add_action( 'save_post_snippet', 'themidev_save_post_options' );

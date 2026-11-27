<?php
/**
 * Header: search dialog. Place just before </header>, after the header__overlay div.
 *
 *     <?php get_template_part( 'template-parts/header/search' ); ?>
 *
 * Searches WordPress (?s=). The pills limit results to tutorials (posts) or the code library
 * (snippets); the code library pill only shows when the "snippet" post type exists.
 *
 * Filters:
 *   themidev_search_scopes   Pills: array of post_type => label.
 *   themidev_search_popular  Quick links: array of label => search term.
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

$themidev_scopes = array( 'post' => __( 'Tutorials', 'themidev' ) );
if ( post_type_exists( 'snippet' ) ) {
	$themidev_scopes['snippet'] = __( 'Code library', 'themidev' );
}
$themidev_scopes = (array) apply_filters( 'themidev_search_scopes', $themidev_scopes );

$themidev_popular = (array) apply_filters(
	'themidev_search_popular',
	array(
		__( 'WordPress', 'themidev' )   => 'wordpress',
		__( 'CSS grid', 'themidev' )    => 'grid',
		__( 'JavaScript', 'themidev' )  => 'javascript',
		__( 'WooCommerce', 'themidev' ) => 'woocommerce',
		__( 'Speed', 'themidev' )       => 'speed',
	)
);

$themidev_current_type = isset( $_GET['post_type'] ) ? sanitize_key( wp_unslash( $_GET['post_type'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
if ( ! isset( $themidev_scopes[ $themidev_current_type ] ) ) {
	$themidev_current_type = key( $themidev_scopes );
}
?>
<!-- Search (opens over the page) -->
<div class="header__search" id="header-search" role="dialog" aria-modal="true" aria-labelledby="header-search-title">
	<div class="header__search-backdrop" data-search-close></div>

	<div class="header__search-panel">
		<p class="header__search-title" id="header-search-title">
			<?php
			/* translators: %s: site name */
			echo esc_html( sprintf( __( 'Search %s', 'themidev' ), get_bloginfo( 'name' ) ) );
			?>
		</p>

		<form class="header__search-form" role="search" action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get">
			<div class="header__search-field">
				<span class="header__search-icon" aria-hidden="true"><?php echo themidev_header_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
				<label class="sr-only" for="header-search-input"><?php esc_html_e( 'Search tutorials and code snippets', 'themidev' ); ?></label>
				<input type="search" class="header__search-input" id="header-search-input" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search tutorials and code snippets...', 'themidev' ); ?>" autocomplete="off" spellcheck="false">
				<button type="submit" class="header__search-submit"><?php esc_html_e( 'Search', 'themidev' ); ?></button>
			</div>

			<div class="header__search-bar">
				<?php if ( count( $themidev_scopes ) > 1 ) : ?>
					<fieldset class="header__search-scope">
						<legend class="sr-only"><?php esc_html_e( 'Search in', 'themidev' ); ?></legend>
						<?php foreach ( $themidev_scopes as $themidev_type => $themidev_label ) : ?>
							<label class="header__search-pill">
								<input type="radio" name="post_type" value="<?php echo esc_attr( $themidev_type ); ?>"<?php checked( $themidev_current_type, $themidev_type ); ?>>
								<span><?php echo esc_html( $themidev_label ); ?></span>
							</label>
						<?php endforeach; ?>
					</fieldset>
				<?php else : ?>
					<input type="hidden" name="post_type" value="<?php echo esc_attr( $themidev_current_type ); ?>">
					<span></span>
				<?php endif; ?>

				<button type="button" class="header__search-close" data-search-close aria-label="<?php esc_attr_e( 'Close search', 'themidev' ); ?>">
					<kbd>Esc</kbd> <?php esc_html_e( 'to close', 'themidev' ); ?>
				</button>
			</div>
		</form>

		<?php if ( $themidev_popular ) : ?>
			<div class="header__search-popular">
				<span class="header__search-popular-label"><?php esc_html_e( 'Popular:', 'themidev' ); ?></span>
				<?php foreach ( $themidev_popular as $themidev_label => $themidev_term ) : ?>
					<a href="<?php echo esc_url( add_query_arg( 's', rawurlencode( $themidev_term ), home_url( '/' ) ) ); ?>" class="header__search-tag"><?php echo esc_html( $themidev_label ); ?></a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</div>

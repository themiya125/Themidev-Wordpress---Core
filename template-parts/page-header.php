<?php
/**
 * Page header banner used on archives, pages and search.
 *
 * Args: title, text, eyebrow.
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

$themidev_args = wp_parse_args(
	$args ?? array(),
	array(
		'eyebrow' => '',
		'title'   => '',
		'text'    => '',
	)
);
?>
<section class="page-header">
	<div class="container page-header__inner">
		<?php themidev_breadcrumbs(); ?>
		<?php if ( $themidev_args['eyebrow'] ) : ?>
			<span class="page-header__eyebrow"><?php echo esc_html( $themidev_args['eyebrow'] ); ?></span>
		<?php endif; ?>
		<h1 class="page-header__title"><?php echo esc_html( $themidev_args['title'] ); ?></h1>
		<?php if ( $themidev_args['text'] ) : ?>
			<p class="page-header__text"><?php echo wp_kses_post( $themidev_args['text'] ); ?></p>
		<?php endif; ?>
	</div>
</section>

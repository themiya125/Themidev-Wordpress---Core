<?php
/**
 * Front page: Tech stack strip (two scrolling rows).
 *
 * The rows are plain data, so you can change them from functions.php
 * with the `themidev_stack_rows` filter, for example:
 *
 *     add_filter( 'themidev_stack_rows', function ( $rows ) {
 *         $rows[0]['items'][] = array( 'name' => 'Vue.js', 'color' => '#42B883' );
 *         return $rows;
 *     } );
 *
 * The JS in main.js (initStackMarquee) duplicates each row for a seamless loop,
 * so every item is only output once here.
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

$themidev_stack_rows = apply_filters(
	'themidev_stack_rows',
	array(
		array(
			'duration' => 45,
			'reverse'  => false,
			'items'    => array(
				array( 'name' => 'HTML5', 'color' => '#E34F26' ),
				array( 'name' => 'CSS3', 'color' => '#1572B6' ),
				array( 'name' => 'JavaScript', 'color' => '#F7DF1E' ),
				array( 'name' => 'PHP', 'color' => '#777BB4' ),
				array( 'name' => 'WordPress', 'color' => '#21759B' ),
				array( 'name' => 'WooCommerce', 'color' => '#96588A' ),
				array( 'name' => 'Elementor', 'color' => '#92003B' ),
				array( 'name' => 'Shopify', 'color' => '#95BF47' ),
				array( 'name' => 'React', 'color' => '#61DAFB' ),
				array( 'name' => 'Tailwind CSS', 'color' => '#06B6D4' ),
			),
		),
		array(
			'duration' => 50,
			'reverse'  => true,
			'items'    => array(
				array( 'name' => 'Sass', 'color' => '#CC6699' ),
				array( 'name' => 'Bootstrap', 'color' => '#7952B3' ),
				array( 'name' => 'jQuery', 'color' => '#0769AD' ),
				array( 'name' => 'MySQL', 'color' => '#4479A1' ),
				array( 'name' => 'Node.js', 'color' => '#5FA04E' ),
				array( 'name' => 'Git', 'color' => '#F05032' ),
				array( 'name' => 'GitHub', 'color' => '#14110F' ),
				array( 'name' => 'Figma', 'color' => '#F24E1E' ),
				array( 'name' => 'Vite', 'color' => '#9135FF' ),
				array( 'name' => 'ACF Pro', 'color' => '#00A8E8' ),
				array( 'name' => 'Gutenberg', 'color' => '#1E1E1E' ),
				array( 'name' => 'Netlify', 'color' => '#00C7B7' ),
			),
		),
	)
);

// Nothing to show? Skip the whole section.
$themidev_stack_rows = array_filter(
	(array) $themidev_stack_rows,
	function ( $row ) {
		return ! empty( $row['items'] );
	}
);
if ( ! $themidev_stack_rows ) {
	return;
}
?>

<section class="stack" id="stack" aria-labelledby="stack-title">
	<div class="container">
		<div class="stack__head">
			<span class="stack__line" aria-hidden="true"></span>
			<h2 class="stack__title" id="stack-title"><?php esc_html_e( 'Technologies I build with', 'themidev' ); ?></h2>
			<span class="stack__line" aria-hidden="true"></span>
		</div>
	</div>

	<div class="stack__marquee">
		<?php foreach ( $themidev_stack_rows as $themidev_row ) : ?>
			<?php
			$themidev_duration = isset( $themidev_row['duration'] ) ? absint( $themidev_row['duration'] ) : 45;
			$themidev_duration = $themidev_duration > 0 ? $themidev_duration : 45;
			$themidev_row_cls  = 'stack__row' . ( ! empty( $themidev_row['reverse'] ) ? ' stack__row--reverse' : '' );
			?>
			<div class="<?php echo esc_attr( $themidev_row_cls ); ?>">
				<ul class="stack__track" style="--duration: <?php echo esc_attr( $themidev_duration ); ?>s">
					<?php foreach ( (array) $themidev_row['items'] as $themidev_item ) : ?>
						<?php
						$themidev_name = isset( $themidev_item['name'] ) ? $themidev_item['name'] : '';
						if ( '' === trim( $themidev_name ) ) {
							continue;
						}
						// Only allow real hex colours; fall back to the brand orange.
						$themidev_color = isset( $themidev_item['color'] ) ? sanitize_hex_color( $themidev_item['color'] ) : '';
						$themidev_color = $themidev_color ? $themidev_color : '#FF6A1A';
						?>
						<li class="stack__item"><span class="stack__dot" style="--c: <?php echo esc_attr( $themidev_color ); ?>"></span><?php echo esc_html( $themidev_name ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endforeach; ?>
	</div>
</section>

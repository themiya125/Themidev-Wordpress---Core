<?php
/**
 * Primary menu walker — outputs:
 * <li class="header__item"><a class="header__link [is-active]">Title [<span class="header__badge">…</span>]</a></li>
 *
 * Badge: Appearance → Menus → Screen Options → tick "Description",
 * then type e.g. "New" in the menu item's Description field.
 *
 * @package ThemiDev
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'ThemiDev_Header_Walker' ) ) :

	class ThemiDev_Header_Walker extends Walker_Nav_Menu {

		public function start_lvl( &$output, $depth = 0, $args = null ) {}

		public function end_lvl( &$output, $depth = 0, $args = null ) {}

		public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
			$item    = $data_object;
			$classes = empty( $item->classes ) ? array() : (array) $item->classes;

			$is_active = (bool) array_intersect(
				array( 'current-menu-item', 'current_page_item', 'current-menu-ancestor', 'current-menu-parent', 'current_page_parent' ),
				$classes
			);

			// On the front page, highlight the "Home" link (/, /#home or #home).
			if ( ! $is_active && is_front_page() ) {
				$path  = untrailingslashit( (string) wp_parse_url( $item->url, PHP_URL_PATH ) );
				$frag  = (string) wp_parse_url( $item->url, PHP_URL_FRAGMENT );
				$home  = untrailingslashit( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ) );
				$is_active = ( $path === $home ) && ( '' === $frag || 'home' === $frag );
			}

			$atts = array(
				'href'         => ! empty( $item->url ) ? $item->url : '#',
				'class'        => 'header__link' . ( $is_active ? ' is-active' : '' ),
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

			$output .= '<li class="header__item">';
			$output .= '<a' . $attributes . '>' . esc_html( $title );
			if ( '' !== $badge ) {
				$output .= ' <span class="header__badge">' . esc_html( $badge ) . '</span>';
			}
			$output .= '</a>';
		}

		public function end_el( &$output, $data_object, $depth = 0, $args = null ) {
			$output .= '</li>';
		}
	}

endif;

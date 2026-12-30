<?php
/**
 * Bloque «Términos» (core/post-terms): añade a cada enlace la clase term-{slug}
 * para poder darle estilo por término (p. ej. el cuadrado de color de la
 * división en la tarjeta de proyecto, .aldakin-card__division).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter(
	'render_block_core/post-terms',
	function ( $content, $block, $instance ) {
		if ( '' === $content || empty( $block['attrs']['term'] ) || ! isset( $instance->context['postId'] ) ) {
			return $content;
		}
		$terms = get_the_terms( (int) $instance->context['postId'], $block['attrs']['term'] );
		if ( ! is_array( $terms ) ) {
			return $content;
		}
		$by_link = array();
		foreach ( $terms as $term ) {
			$link = get_term_link( $term );
			if ( ! is_wp_error( $link ) ) {
				$by_link[ $link ] = $term->slug;
			}
		}
		$tags = new WP_HTML_Tag_Processor( $content );
		while ( $tags->next_tag( 'a' ) ) {
			$href = $tags->get_attribute( 'href' );
			if ( is_string( $href ) && isset( $by_link[ $href ] ) ) {
				$tags->add_class( 'term-' . sanitize_html_class( $by_link[ $href ] ) );
			}
		}
		return $tags->get_updated_html();
	},
	10,
	3
);

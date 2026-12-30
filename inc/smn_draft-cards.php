<?php
/**
 * Servicios en borrador dentro de los listados de servicios.
 *
 * Los Query Loop de páginas filtrados por página padre (los listados de servicios de
 * cada división) incluyen también las páginas hijas en borrador. El estado decide
 * cómo se pintan: publicada = tarjeta con enlace; borrador = tarjeta sin enlace
 * (sin título enlazado, sin «+»/botón y sin efecto hover; ver .status-draft en
 * _secciones.scss). Los borradores siguen sin ser accesibles (404) y no salen en el
 * sitemap ni en el buscador: solo se añaden a estos listados.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter(
	'query_loop_block_query_vars',
	function ( $query ) {
		if ( is_admin() || 'page' !== ( $query['post_type'] ?? '' ) || empty( $query['post_parent__in'] ) ) {
			return $query;
		}
		// Solo hijas de páginas publicadas (las divisiones): nunca la página «Servicio» ni otros borradores sueltos.
		$parents = array_filter(
			array_map( 'intval', (array) $query['post_parent__in'] ),
			function ( $id ) {
				return 'publish' === get_post_status( $id );
			}
		);
		if ( $parents ) {
			$query['post_parent__in'] = array_values( $parents );
			$query['post_status']     = array( 'publish', 'draft' );
		}
		return $query;
	}
);

// Borrador: el título se pinta sin enlace (y así tampoco hay enlace estirado a toda la tarjeta).
add_filter(
	'render_block_core/post-title',
	function ( $content, $block, $instance ) {
		if ( empty( $instance->context['postId'] ) || 'draft' !== get_post_status( (int) $instance->context['postId'] ) ) {
			return $content;
		}
		return preg_replace( '#<a\b[^>]*>(.*?)</a>#s', '$1', $content );
	},
	10,
	3
);

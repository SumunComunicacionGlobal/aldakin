<?php
/**
 * Consultas automáticas de las páginas de servicio (T3).
 *
 * Los patrones sincronizados «T3 · Servicios relacionados», «T3 · Casos relacionados» y
 * «T3 · Recursos relacionados» llevan un Query Loop con una clase que dice qué calcular.
 * El filtro se calcula a partir de la página que se está viendo, así que el mismo patrón
 * sirve en todas las T3 sin tocar la consulta en cada página:
 *
 * - aldakin-q-servicios: páginas hermanas de la actual (mismo padre), sin ella misma,
 *   por orden de página (menu_order). Los borradores salen como tarjeta sin enlace
 *   (smn_draft-cards.php).
 * - aldakin-q-casos: proyectos de la línea de servicio de la división madre; primero los
 *   que tienen ficha (sin «sin_ficha»), por orden de página del proyecto.
 * - aldakin-q-recursos: entradas con la etiqueta rel-{slug de la página}.
 *
 * Selección a mano: los campos ACF «Casos a mano» (aldakin_t3_casos) y «Recursos a mano»
 * (aldakin_t3_recursos) de la página, si están rellenos, mandan sobre el cálculo y se
 * respeta el orden elegido.
 *
 * Sin página (editor, REST) la consulta queda tal como está guardada en el patrón.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Página actual para las consultas T3. */
function aldakin_t3_page_id() {
	$id = is_singular() ? get_queried_object_id() : 0;
	return $id ? (int) $id : (int) get_the_ID();
}

/** IDs elegidos a mano en un campo ACF de relación de la página (vacío si no hay). */
function aldakin_t3_manual( $page_id, $field ) {
	$ids = get_post_meta( $page_id, $field, true );
	return is_array( $ids ) ? array_values( array_filter( array_map( 'intval', $ids ) ) ) : array();
}

/** Consulta limitada a los IDs elegidos, en su orden. */
function aldakin_t3_apply_manual( $query, $ids ) {
	$query['post__in']       = $ids;
	$query['orderby']        = 'post__in';
	$query['posts_per_page'] = count( $ids );
	unset( $query['tax_query'], $query['order'], $query['offset'] );
	return $query;
}

/** Término de linea-servicio de la división (página padre) de una página de servicio. */
function aldakin_t3_linea_servicio( $page_id ) {
	$hub = (int) wp_get_post_parent_id( $page_id );
	if ( ! $hub ) {
		return 0;
	}
	$slug = get_post_field( 'post_name', $hub );
	$map  = array( 'automatizacion-robotica' => 'automatizacion-y-robotica' );
	$term = get_term_by( 'slug', $map[ $slug ] ?? $slug, 'linea-servicio' );
	return $term ? (int) $term->term_id : 0;
}

// Marca en el contexto del Query Loop qué consulta automática toca (la clase va en el bloque core/query).
add_filter(
	'render_block_context',
	function ( $context, $parsed_block, $parent_block ) {
		if ( ! ( $parent_block instanceof WP_Block ) || 'core/query' !== $parent_block->name
			|| ! isset( $context['query'] ) || ! is_array( $context['query'] ) ) {
			return $context;
		}
		if ( preg_match( '/\baldakin-q-(servicios|casos|recursos)\b/', $parent_block->attributes['className'] ?? '', $m ) ) {
			$context['query']['aldakinT3'] = $m[1];
		}
		return $context;
	},
	10,
	3
);

// Prioridad 5: antes que smn_draft-cards.php, que añade los borradores a las hermanas.
add_filter(
	'query_loop_block_query_vars',
	function ( $query, $block ) {
		$tipo = $block->context['query']['aldakinT3'] ?? '';
		$page = $tipo ? aldakin_t3_page_id() : 0;
		if ( ! $page || 'page' !== get_post_type( $page ) ) {
			return $query;
		}

		if ( 'servicios' === $tipo ) {
			$parent = (int) wp_get_post_parent_id( $page );
			if ( $parent ) {
				$query['post_parent__in'] = array( $parent );
				$query['post__not_in']    = array( $page );
				$query['orderby']         = array( 'menu_order' => 'ASC', 'title' => 'ASC' );
				unset( $query['order'] );
			}
		} elseif ( 'casos' === $tipo && ( $manual = aldakin_t3_manual( $page, 'aldakin_t3_casos' ) ) ) {
			$query = aldakin_t3_apply_manual( $query, $manual );
		} elseif ( 'recursos' === $tipo && ( $manual = aldakin_t3_manual( $page, 'aldakin_t3_recursos' ) ) ) {
			$query = aldakin_t3_apply_manual( $query, $manual );
		} elseif ( 'casos' === $tipo ) {
			$term = aldakin_t3_linea_servicio( $page );
			if ( $term ) {
				$ids = get_posts(
					array(
						'post_type'      => 'proyecto',
						'posts_per_page' => -1,
						'fields'         => 'ids',
						'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
						'tax_query'      => array( array( 'taxonomy' => 'linea-servicio', 'terms' => $term ) ),
					)
				);
				$con_ficha = array_filter( $ids, function ( $id ) { return ! get_post_meta( $id, 'sin_ficha', true ); } );
				$ids       = array_values( array_unique( array_merge( $con_ficha, $ids ) ) );
				$query['post__in'] = $ids ? $ids : array( 0 );
				$query['orderby']  = 'post__in';
				unset( $query['tax_query'], $query['order'] );
			}
		} elseif ( 'recursos' === $tipo ) {
			$tag = get_term_by( 'slug', 'rel-' . get_post_field( 'post_name', $page ), 'post_tag' );
			if ( $tag ) {
				$query['tax_query'] = array( array( 'taxonomy' => 'post_tag', 'terms' => (int) $tag->term_id ) );
			}
		}
		return $query;
	},
	5,
	2
);

<?php
/**
 * Proyectos de I+D+i: taxonomía interna para marcar qué proyectos salen en el carrusel
 * «Proyectos insignia» de la página Innovación.
 *
 * Es oculta: sin archivo, sin URL y sin filtro público. Solo se ve en el editor del proyecto
 * (panel «I+D+i») y en la columna del listado de proyectos. Para que un proyecto salga en el
 * carrusel basta con marcar el término «Proyecto de I+D+i».
 *
 * El Query Loop que filtra lleva la clase «aldakin-proyectos-idi». Como la taxonomía no es
 * pública, el filtro no puede ir en taxQuery (WordPress solo admite taxonomías públicas ahí):
 * se añade aquí al construir la consulta. En el editor el Query Loop muestra todos los proyectos.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'init',
	function () {
		register_taxonomy(
			'aldakin_idi',
			'proyecto',
			array(
				'labels'             => array(
					'name'          => __( 'I+D+i', 'aldakin' ),
					'singular_name' => __( 'I+D+i', 'aldakin' ),
					'menu_name'     => __( 'I+D+i', 'aldakin' ),
					'all_items'     => __( 'Todos', 'aldakin' ),
					'edit_item'     => __( 'Editar', 'aldakin' ),
					'add_new_item'  => __( 'Añadir término', 'aldakin' ),
				),
				'public'             => false,
				'publicly_queryable' => false,
				'show_ui'            => true,
				'show_in_menu'       => true,
				'show_in_nav_menus'  => false,
				'show_tagcloud'      => false,
				'show_in_rest'       => true,
				'show_admin_column'  => true,
				'hierarchical'       => true,
				'query_var'          => false,
				'rewrite'            => false,
			)
		);
	}
);

// Marca la consulta del Query Loop con clase «aldakin-proyectos-idi» (contexto que recibe
// la Plantilla de entrada) para que se filtre abajo.
add_filter(
	'render_block_context',
	function ( $context, $parsed_block, $parent_block ) {
		if ( $parent_block instanceof WP_Block
			&& 'core/query' === $parent_block->name
			&& false !== strpos( $parent_block->attributes['className'] ?? '', 'aldakin-proyectos-idi' )
			&& isset( $context['query'] ) && is_array( $context['query'] ) ) {
			$context['query']['aldakinIdi'] = true;
		}
		return $context;
	},
	10,
	3
);

add_filter(
	'query_loop_block_query_vars',
	function ( $query, $block ) {
		if ( empty( $block->context['query']['aldakinIdi'] ) ) {
			return $query;
		}
		$query['tax_query']   = $query['tax_query'] ?? array(); // phpcs:ignore WordPress.DB.SlowDBQuery
		$query['tax_query'][] = array(
			'taxonomy' => 'aldakin_idi',
			'operator' => 'EXISTS',
		);
		return $query;
	},
	10,
	2
);

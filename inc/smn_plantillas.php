<?php
/**
 * Apoyo PHP de las plantillas T4, T7 y T8.
 *
 * @package aldakin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Campos ACF de Proyecto legibles por los bloques (enlaces de bloque
 * «core/post-meta»): la ubicación sale como subtítulo de las tarjetas.
 */
add_action(
	'init',
	function () {
		foreach ( array( 'cliente', 'ubicacion', 'anio' ) as $key ) {
			register_post_meta(
				'proyecto',
				$key,
				array(
					'type'          => 'string',
					'single'        => true,
					'show_in_rest'  => true,
					'auth_callback' => static function () {
						return current_user_can( 'edit_posts' );
					},
				)
			);
		}
	}
);

/**
 * Clase con el slug del término en las listas de términos (core/categories),
 * para colorear chips y tarjetas por línea de servicio o categoría.
 */
add_filter(
	'category_css_class',
	function ( $classes, $term ) {
		if ( $term instanceof WP_Term ) {
			$classes[] = 'cat-item-' . $term->slug;
		}
		return $classes;
	},
	10,
	2
);

/**
 * Id en los H2 del artículo para el índice «En este artículo».
 */
add_filter(
	'render_block_core/heading',
	function ( $content, $block ) {
		if ( ! is_singular( 'post' ) || 2 !== (int) ( $block['attrs']['level'] ?? 2 ) || false !== strpos( $content, ' id="' ) ) {
			return $content;
		}
		$text = trim( wp_strip_all_tags( $content ) );
		if ( '' === $text ) {
			return $content;
		}
		return preg_replace( '/<h2\b/', '<h2 id="' . esc_attr( sanitize_title( $text ) ) . '"', $content, 1 );
	},
	10,
	2
);

/**
 * Añade ids a los H2 del bloque clásico para que funcionen los enlaces del índice.
 */
add_filter(
	'render_block_core/freeform',
	function ( $content ) {
		if ( ! is_singular( 'post' ) ) {
			return $content;
		}
		return preg_replace_callback(
			'/<h2\b([^>]*)>(.*?)<\/h2\s*>/is',
			function ( $matches ) {
				if ( preg_match( '/\bid\s*=/i', $matches[1] ) ) {
					return $matches[0];
				}
				$text = trim( wp_strip_all_tags( $matches[2] ) );
				if ( '' === $text ) {
					return $matches[0];
				}
				return preg_replace( '/<h2\b/i', '<h2 id="' . esc_attr( sanitize_title( $text ) ) . '"', $matches[0], 1 );
			},
			$content
		);
	},
	10,
	1
);

/**
 * [aldakin_toc] Índice del artículo con sus H2.
 */
add_shortcode(
	'aldakin_toc',
	function () {
		$post = get_post();
		if ( ! $post ) {
			return '';
		}
		$items = array();
		foreach ( parse_blocks( $post->post_content ) as $block ) {
			if ( 'core/heading' === $block['blockName'] && 2 === (int) ( $block['attrs']['level'] ?? 2 ) ) {
				$text = trim( wp_strip_all_tags( $block['innerHTML'] ) );
				$id   = sanitize_title( $text );
			} elseif ( 'core/freeform' === $block['blockName'] && preg_match_all( '/<h2\b([^>]*)>(.*?)<\/h2\s*>/is', $block['innerHTML'], $headings, PREG_SET_ORDER ) ) {
				foreach ( $headings as $heading ) {
					$text = trim( wp_strip_all_tags( $heading[2] ) );
					if ( '' === $text ) {
						continue;
					}
					$id = sanitize_title( $text );
					if ( preg_match( '/\bid\s*=\s*(["\'])(.*?)\1/i', $heading[1], $id_match ) ) {
						$id = $id_match[2];
					}
					$items[] = sprintf( '<li><a href="#%s">%s</a></li>', esc_attr( $id ), esc_html( $text ) );
				}
				continue;
			} else {
				continue;
			}
			if ( '' !== $text ) {
				$items[] = sprintf( '<li><a href="#%s">%s</a></li>', esc_attr( $id ), esc_html( $text ) );
			}
		}
		if ( ! $items ) {
			return '';
		}
		return '<nav class="aldakin-toc" aria-label="' . esc_attr__( 'En este artículo', 'smn' ) . '"><p class="is-style-eyebrow">' . esc_html__( 'En este artículo', 'smn' ) . '</p><ol>' . implode( '', $items ) . '</ol></nav>';
	}
);

/**
 * [aldakin_share] Enlaces para compartir: copiar enlace, LinkedIn y correo.
 */
add_shortcode(
	'aldakin_share',
	function () {
		$url   = get_permalink();
		$title = get_the_title();
		if ( ! $url ) {
			return '';
		}
		$linkedin = 'https://www.linkedin.com/sharing/share-offsite/?url=' . rawurlencode( $url );
		$mail     = 'mailto:?subject=' . rawurlencode( $title ) . '&body=' . rawurlencode( $url );

		return '<ul class="aldakin-share">'
			. '<li><button type="button" data-url="' . esc_url( $url ) . '" onclick="navigator.clipboard&&navigator.clipboard.writeText(this.dataset.url);this.textContent=\'' . esc_js( __( 'Copiado', 'smn' ) ) . '\'">' . esc_html__( 'Copiar enlace', 'smn' ) . '</button></li>'
			. '<li><a href="' . esc_url( $linkedin ) . '" target="_blank" rel="noopener">LinkedIn</a></li>'
			. '<li><a href="' . esc_url( $mail ) . '">' . esc_html__( 'Email', 'smn' ) . '</a></li>'
			. '</ul>';
	}
);

/**
 * [aldakin_extracto_puro] Para mostrar el extracto puro del post si existe, vacío si no existe.
 */
add_shortcode(
	'aldakin_extracto_puro',
	function () {
		$excerpt = get_post_field( 'post_excerpt', get_the_ID() );
		if ( ! $excerpt ) {
			return '';
		}

		return '<div class="aldakin-hero__lead wp-block-post-excerpt has-big-font-size">' . ( $excerpt ? $excerpt : '' ) . '</div>';
	}
);

/**
 * Filtro del listado de proyectos sin URLs de taxonomía.
 * Los archivos de «sector» y «linea-servicio» redirigen a /proyectos/ (no deben existir como URL),
 * así que los chips filtran el propio listado con ?servicio=slug y ?sector-proyecto=slug.
 */
function smn_filtros_proyectos() {
	return array(
		'linea-servicio' => 'servicio',
		'sector'         => 'sector-proyecto',
	);
}

add_filter(
	'render_block_core/categories',
	function ( $html, $block ) {
		$tax = $block['attrs']['taxonomy'] ?? '';
		$map = smn_filtros_proyectos();
		if ( ! isset( $map[ $tax ] ) || false === strpos( $block['attrs']['className'] ?? '', 'is-style-chips' ) ) {
			return $html;
		}
		$param   = $map[ $tax ];
		$current = isset( $_GET[ $param ] ) ? sanitize_title( wp_unslash( $_GET[ $param ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$base    = home_url( '/proyectos/' );
		return preg_replace_callback(
			'#<li class="([^"]*)"><a href="[^"]*[?&]' . preg_quote( $tax, '#' ) . '=([a-z0-9-]+)"#',
			function ( $m ) use ( $param, $current, $base ) {
				$cls = $m[1] . ( $m[2] === $current ? ' current-cat' : '' );
				return '<li class="' . esc_attr( $cls ) . '"><a href="' . esc_url( add_query_arg( $param, $m[2], $base ) ) . '"' . ( $m[2] === $current ? ' aria-current="page"' : '' );
			},
			$html
		);
	},
	10,
	2
);

add_filter(
	'query_loop_block_query_vars',
	function ( $query, $block ) {
		if ( 'proyecto' !== ( $query['post_type'] ?? '' ) || 21 !== (int) ( $block->context['queryId'] ?? 0 ) ) {
			return $query;
		}
		foreach ( smn_filtros_proyectos() as $tax => $param ) {
			if ( empty( $_GET[ $param ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
				continue;
			}
			$query['tax_query']   = $query['tax_query'] ?? array(); // phpcs:ignore WordPress.DB.SlowDBQuery
			$query['tax_query'][] = array(
				'taxonomy' => $tax,
				'field'    => 'slug',
				'terms'    => sanitize_title( wp_unslash( $_GET[ $param ] ) ), // phpcs:ignore WordPress.Security.NonceVerification
			);
		}
		return $query;
	},
	10,
	2
);

/**
 * Comportamientos de proyectos «sin ficha», también usados por contenidos Copydoc.
 * El plugin conserva estos hooks mientras está activo; el tema los aporta al desactivarlo.
 */
if ( ! function_exists( 'sumun_copydoc_enqueue' ) ) {
	function smn_proyecto_sin_ficha( $post_id ) {
		return (bool) get_post_meta( $post_id, 'sin_ficha', true );
	}

	add_filter(
		'post_class',
		function ( $classes, $css_class, $post_id ) {
			if ( smn_proyecto_sin_ficha( $post_id ) ) {
				$classes[] = 'sin-ficha';
			}
			return $classes;
		},
		10,
		3
	);

	add_filter(
		'render_block',
		function ( $html, $block, $instance ) {
			$names = array( 'core/post-title', 'core/post-featured-image', 'core/read-more' );
			if ( ! in_array( $block['blockName'] ?? '', $names, true ) || empty( $instance->context['postId'] ) ) {
				return $html;
			}
			if ( ! smn_proyecto_sin_ficha( $instance->context['postId'] ) ) {
				return $html;
			}
			if ( 'core/read-more' === $block['blockName'] ) {
				return '';
			}
			return preg_replace( '#</?a\b[^>]*>#i', '', $html );
		},
		10,
		3
	);

	add_action(
		'template_redirect',
		function () {
			if ( is_tax( array( 'sector', 'linea-servicio' ) ) ) {
				wp_safe_redirect( home_url( '/proyectos/' ), 301 );
				exit;
			}
		}
	);

	add_action(
		'template_redirect',
		function () {
			if ( is_singular() && smn_proyecto_sin_ficha( get_queried_object_id() ) && ! is_preview() ) {
				wp_safe_redirect( home_url( '/proyectos/' ), 302 );
				exit;
			}
		}
	);
}

/**
 * Migas de Rank Math: quita los ancestros que no están publicados (p. ej. la página «Servicio», en borrador),
 * para no enlazar a una página que el visitante no puede ver.
 */
add_filter(
	'rank_math/frontend/breadcrumb/items',
	function ( $crumbs ) {
		$last = count( $crumbs ) - 1;
		foreach ( $crumbs as $i => $crumb ) {
			if ( $i === $last || empty( $crumb[1] ) ) {
				continue;
			}
			$id = url_to_postid( $crumb[1] );
			if ( $id && 'publish' !== get_post_status( $id ) ) {
				unset( $crumbs[ $i ] );
			}
		}
		return array_values( $crumbs );
	}
);

/**
 * Migas de Rank Math en las fichas de proyecto: «Inicio › Proyectos › Ficha».
 * El tipo Proyecto no tiene archivo (/proyectos/ es una página), así que Rank Math
 * no añade ese paso por sí mismo: se inserta enlazado a la página Proyectos.
 */
add_filter(
	'rank_math/frontend/breadcrumb/items',
	function ( $crumbs ) {
		if ( ! is_singular( 'proyecto' ) || count( $crumbs ) < 2 ) {
			return $crumbs;
		}
		$pagina = get_page_by_path( 'proyectos' );
		$url    = $pagina ? get_permalink( $pagina ) : home_url( '/proyectos/' );
		foreach ( $crumbs as $crumb ) {
			if ( ! empty( $crumb[1] ) && untrailingslashit( $crumb[1] ) === untrailingslashit( $url ) ) {
				return $crumbs;
			}
		}
		$titulo = $pagina ? get_the_title( $pagina ) : __( 'Proyectos', 'smn' );
		array_splice( $crumbs, 1, 0, array( array( $titulo, $url, true ) ) );
		return $crumbs;
	},
	20
);

/**
 * Archivos de categoría de entradas y página del blog (Noticias): 13 en la primera página (la primera, destacada a lo ancho)
 * y 12 en las siguientes, sin saltar ni repetir entradas.
 */
const SMN_CATEGORIA_PRIMERA = 13;
const SMN_CATEGORIA_RESTO   = 12;

add_action(
	'pre_get_posts',
	function ( $query ) {
		if ( is_admin() || ! $query->is_main_query() || ! ( $query->is_category() || $query->is_home() ) ) {
			return;
		}
		$paged = max( 1, (int) $query->get( 'paged' ) );
		if ( 1 === $paged ) {
			$query->set( 'posts_per_page', SMN_CATEGORIA_PRIMERA );
		} else {
			$query->set( 'posts_per_page', SMN_CATEGORIA_RESTO );
			$query->set( 'offset', SMN_CATEGORIA_PRIMERA + ( $paged - 2 ) * SMN_CATEGORIA_RESTO );
		}
	}
);

// Número de páginas real (la 1.ª con 13 y las demás con 12).
add_filter(
	'the_posts',
	function ( $posts, $query ) {
		if ( is_admin() || ! $query->is_main_query() || ! ( $query->is_category() || $query->is_home() ) ) {
			return $posts;
		}
		$total = (int) $query->found_posts;
		$query->max_num_pages = $total <= SMN_CATEGORIA_PRIMERA ? 1 : 1 + (int) ceil( ( $total - SMN_CATEGORIA_PRIMERA ) / SMN_CATEGORIA_RESTO );
		return $posts;
	},
	10,
	2
);

<?php
/**
 * Categoría de patrones del theme.
 *
 * @package aldakin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'init',
	function () {
		register_block_pattern_category(
			'aldakin',
			array(
				'label'       => __( 'ALDAKIN · Secciones', 'smn' ),
				'description' => __( 'Secciones del diseño de ALDAKIN.', 'smn' ),
			)
		);
	}
);

/**
 * Comprueba si una URL apunta a la página actual, absoluta o por su ruta.
 */
function smn_is_current_page_url( $url, $current, $path ) {
	$url = untrailingslashit( html_entity_decode( $url ) );
	return $url === $current || ( '' !== $path && $url === $path );
}

/**
 * Listas con la clase «aldakin-hide-current»: quita el elemento que enlaza
 * a la página actual (p. ej. «Otras sedes» dentro de cada sede).
 */
add_filter(
	'render_block_core/list',
	function ( $content, $block ) {
		$class = $block['attrs']['className'] ?? '';
		if ( false === strpos( $class, 'aldakin-hide-current' ) || ! is_singular() ) {
			return $content;
		}
		$current = untrailingslashit( (string) get_permalink() );
		$path    = untrailingslashit( (string) wp_parse_url( $current, PHP_URL_PATH ) );

		return preg_replace_callback(
			'#<li[^>]*>.*?</li>#s',
			function ( $m ) use ( $current, $path ) {
				if ( preg_match( '#href="([^"]+)"#', $m[0], $href ) ) {
					if ( smn_is_current_page_url( $href[1], $current, $path ) ) {
						return '';
					}
				}
				return $m[0];
			},
			$content
		);
	},
	10,
	2
);

/**
 * En cuadrículas «aldakin-hide-current», oculta el grupo más cercano al enlace actual.
 */
add_filter(
	'render_block_core/group',
	function ( $content ) {
		if ( ! is_singular() || false === strpos( $content, 'aldakin-hide-current' ) ) {
			return $content;
		}

		$processor = WP_HTML_Processor::create_fragment( $content );
		if ( ! $processor ) {
			error_log( 'ALDAKIN: no se pudo analizar la cuadrícula aldakin-hide-current.' ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
			return $content;
		}
		if ( ! $processor->next_tag() || ! $processor->has_class( 'aldakin-hide-current' ) || ( ! $processor->has_class( 'is-layout-grid' ) && ! $processor->has_class( 'is-display-grid' ) ) ) {
			return $content;
		}

		$current = untrailingslashit( (string) get_permalink() );
		$path    = untrailingslashit( (string) wp_parse_url( $current, PHP_URL_PATH ) );
		$groups  = array();
		$hidden  = array();
		$index   = 0;
		do {
			$depth = $processor->get_current_depth();
			while ( $groups && array_key_last( $groups ) >= $depth ) {
				array_pop( $groups );
			}

			if ( 'A' === $processor->get_tag() && $groups ) {
				$href = $processor->get_attribute( 'href' );
				if ( is_string( $href ) && smn_is_current_page_url( $href, $current, $path ) ) {
					$hidden[ end( $groups ) ] = true;
				}
			}
			if ( $processor->has_class( 'wp-block-group' ) ) {
				$groups[ $depth ] = ++$index;
			}
		} while ( $processor->next_tag() );

		if ( $processor->get_last_error() ) {
			error_log( 'ALDAKIN: error al analizar la cuadrícula aldakin-hide-current: ' . $processor->get_last_error() ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
			return $content;
		}
		if ( ! $hidden ) {
			return $content;
		}

		$processor = WP_HTML_Processor::create_fragment( $content );
		$index     = 0;
		while ( $processor->next_tag() ) {
			if ( ! $processor->has_class( 'wp-block-group' ) || ! isset( $hidden[ ++$index ] ) ) {
				continue;
			}
			$style = $processor->get_attribute( 'style' );
			$style = is_string( $style ) ? rtrim( $style, " \t\n\r\0\x0B;" ) . '; ' : '';
			if ( ! $processor->set_attribute( 'hidden', true ) || ! $processor->set_attribute( 'style', $style . 'display: none !important;' ) ) {
				error_log( 'ALDAKIN: no se pudo ocultar un grupo de la cuadrícula aldakin-hide-current.' ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
				return $content;
			}
		}

		if ( $processor->get_last_error() ) {
			error_log( 'ALDAKIN: error al actualizar la cuadrícula aldakin-hide-current: ' . $processor->get_last_error() ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
			return $content;
		}

		return $processor->get_updated_html();
	}
);

/**
 * Migas: quita los antepasados sin publicar (p. ej. «Servicio», que sigue en
 * borrador solo como padre de las URLs /servicio/…), para no enlazar a una
 * página que los visitantes no pueden ver.
 */
add_filter(
	'block_core_breadcrumbs_items',
	function ( $items ) {
		if ( ! is_singular() ) {
			return $items;
		}
		$hidden = array();
		foreach ( get_post_ancestors( get_queried_object_id() ) as $ancestor_id ) {
			if ( 'publish' !== get_post_status( $ancestor_id ) ) {
				$hidden[] = get_permalink( $ancestor_id );
			}
		}
		if ( ! $hidden ) {
			return $items;
		}
		return array_values(
			array_filter(
				$items,
				function ( $item ) use ( $hidden ) {
					return empty( $item['url'] ) || ! in_array( $item['url'], $hidden, true );
				}
			)
		);
	}
);

/**
 * Vista previa de un patrón en local: /?aldakin_preview=slug-del-patron
 * Solo en entornos «local» o «development»; no hace nada en producción.
 */
add_action(
	'template_redirect',
	function () {
		if ( empty( $_GET['aldakin_preview'] ) || ! in_array( wp_get_environment_type(), array( 'local', 'development' ), true ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return;
		}
		$slug     = 'aldakin/' . sanitize_key( wp_unslash( $_GET['aldakin_preview'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
		$registry = WP_Block_Patterns_Registry::get_instance();
		if ( ! $registry->is_registered( $slug ) ) {
			return;
		}
		$markup = '<!-- wp:template-part {"slug":"header-dark","tagName":"header","className":"site-header site-header--overlay"} /-->'
			. '<!-- wp:group {"tagName":"main"} --><main class="wp-block-group"><!-- wp:pattern {"slug":"' . $slug . '"} /--></main><!-- /wp:group -->'
			. '<!-- wp:template-part {"slug":"footer","tagName":"footer","className":"site-footer"} /-->';
		$html = do_blocks( $markup );
		?><!DOCTYPE html>
<html <?php language_attributes(); ?>><head><meta charset="<?php bloginfo( 'charset' ); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>><div class="wp-site-blocks"><?php echo $html; // phpcs:ignore ?></div><?php wp_footer(); ?></body></html>
		<?php
		exit;
	}
);

/**
 * Vista previa local de una página rehecha: /pagina/?aldakin_borrador=1
 * Pinta la página con el contenido de wp-content/aldakin-preview/{ID}.html en lugar del guardado.
 * Solo en entornos «local» o «development»; no guarda nada.
 */
add_filter(
	'the_content',
	function ( $content ) {
		if ( empty( $_GET['aldakin_borrador'] ) || ! in_array( wp_get_environment_type(), array( 'local', 'development' ), true ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return $content;
		}
		$file = WP_CONTENT_DIR . '/aldakin-preview/' . get_the_ID() . '.html';
		return ( is_main_query() && in_the_loop() || is_singular() ) && is_readable( $file ) && get_the_ID() === get_queried_object_id() ? file_get_contents( $file ) : $content; // phpcs:ignore WordPress.WP.AlternativeFunctions
	},
	1
);

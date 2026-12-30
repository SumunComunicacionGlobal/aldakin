<?php
/**
 * Megamenús.
 *
 * Un submenú de la navegación se sustituye por un patrón sincronizado (Apariencia › Editor › Patrones):
 * el ítem lleva la clase adicional «aldakin-mega-{nombre}» y se pinta el patrón cuyo slug es
 * «megamenu-{nombre}». Ejemplo: «aldakin-mega-servicios» → patrón «Megamenú · Servicios»
 * (slug megamenu-servicios). Para otro megamenú (p. ej. Recursos) basta con crear el patrón
 * «megamenu-recursos» y poner la clase «aldakin-mega-recursos» al ítem.
 *
 * El mismo patrón sirve en escritorio (panel a todo el ancho bajo la cabecera) y en la
 * superposición del menú móvil (apilado). Si el patrón no existe o no está publicado,
 * el submenú se pinta tal cual, con sus ítems de la navegación.
 *
 * Estilos: sass/components/_megamenu.scss. Comportamiento: assets/js/megamenu.js.
 *
 * @package aldakin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Devuelve el patrón sincronizado publicado de un megamenú, o null.
 *
 * @param string $name Nombre del megamenú (lo que sigue a «aldakin-mega-»).
 * @return WP_Post|null
 */
function smn_megamenu_pattern( $name ) {
	$pattern = get_page_by_path( 'megamenu-' . $name, OBJECT, 'wp_block' );
	return ( $pattern && 'publish' === $pattern->post_status ) ? $pattern : null;
}

add_filter(
	'render_block_core/navigation-submenu',
	function ( $html, $block ) {
		$class = $block['attrs']['className'] ?? '';
		if ( ! preg_match( '/(?:^|\s)aldakin-mega-([a-z0-9-]+)/', $class, $m ) ) {
			return $html;
		}
		$pattern = smn_megamenu_pattern( $m[1] );
		if ( ! $pattern ) {
			return $html;
		}

		// Contenido del <ul> del submenú (el primero abre el panel; el último </ul> lo cierra).
		$open  = strpos( $html, '<ul class="wp-block-navigation__submenu-container' );
		$close = strrpos( $html, '</ul>' );
		if ( false === $open || false === $close || $close < $open ) {
			return $html;
		}
		$open_end = strpos( $html, '>', $open ) + 1;

		$panel = do_blocks( '<!-- wp:block {"ref":' . (int) $pattern->ID . '} /-->' );
		$html  = substr( $html, 0, $open_end ) . '<li class="aldakin-mega__panel">' . $panel . '</li>' . substr( $html, $close );

		$p = new WP_HTML_Tag_Processor( $html );
		if ( $p->next_tag( 'li' ) ) {
			$p->add_class( 'has-megamenu' );
		}
		if ( $p->next_tag( array( 'tag_name' => 'ul', 'class_name' => 'wp-block-navigation__submenu-container' ) ) ) {
			$p->add_class( 'aldakin-mega__container' );
		}
		return $p->get_updated_html();
	},
	10,
	2
);

/**
 * «Lista de páginas» con página madre: core solo pinta las páginas cuya cadena de madres está
 * publicada entera, y los hubs de servicio cuelgan de «Servicio» (236), que es un borrador.
 * Si la lista sale vacía, se pinta aquí con las hijas publicadas de esa página
 * (en el orden de «Orden» y, a igualdad, por título), con el mismo marcado que core.
 */
add_filter(
	'render_block_core/page-list',
	function ( $html, $block ) {
		$parent = (int) ( $block['attrs']['parentPageID'] ?? 0 );
		if ( ! $parent || false !== strpos( $html, '<li' ) ) {
			return $html;
		}
		$pages = get_pages(
			array(
				'parent'       => $parent,
				'hierarchical' => false,
				'sort_column'  => 'menu_order,post_title',
				'sort_order'   => 'ASC',
			)
		);
		if ( ! $pages ) {
			return $html;
		}
		$items = '';
		foreach ( $pages as $page ) {
			$current = is_page( $page->ID ) ? ' current-menu-item' : '';
			$aria    = $current ? ' aria-current="page"' : '';
			$items  .= '<li class="wp-block-pages-list__item' . $current . '"><a class="wp-block-pages-list__item__link" href="' . esc_url( get_permalink( $page ) ) . '"' . $aria . '>' . esc_html( get_the_title( $page ) ) . '</a></li>';
		}
		$class = trim( 'wp-block-page-list ' . ( $block['attrs']['className'] ?? '' ) );
		return '<ul class="' . esc_attr( $class ) . '">' . $items . '</ul>';
	},
	10,
	2
);

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_script(
			'smn-megamenu',
			get_template_directory_uri() . '/assets/js/megamenu.js',
			array(),
			filemtime( get_template_directory() . '/assets/js/megamenu.js' ),
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
	}
);

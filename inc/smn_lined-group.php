<?php
/**
 * Grupo «lined-group» en cuadrícula: el separador vertical se dibuja en el centro del hueco
 * entre columnas (--lined-gap, sass/components/_group.scss). Se toma el mismo hueco horizontal
 * que usa WordPress para el bloque (el suyo o, si no tiene, el de Estilos › Grupo), así el
 * número de columnas que calcula WordPress y el separador cuadran con cualquier configuración.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function smn_lined_group_gap( $html, $block ) {
	$class = $block['attrs']['className'] ?? '';
	if ( false === strpos( $class, 'is-style-lined-group' ) || 'grid' !== ( $block['attrs']['layout']['type'] ?? '' ) ) {
		return $html;
	}

	$gap = $block['attrs']['style']['spacing']['blockGap'] ?? null;
	if ( is_array( $gap ) ) {
		$gap = $gap['left'] ?? null;
	}
	if ( ! is_string( $gap ) || '' === $gap ) {
		$gap = wp_get_global_styles( array( 'spacing', 'blockGap' ), array( 'block_name' => 'core/group' ) );
	}
	if ( ! is_string( $gap ) || '' === $gap ) {
		return $html;
	}
	if ( 0 === strpos( $gap, 'var:' ) ) {
		$gap = 'var(--wp--' . str_replace( '|', '--', substr( $gap, 4 ) ) . ')';
	}

	$p = new WP_HTML_Tag_Processor( $html );
	if ( $p->next_tag() ) {
		$style = (string) $p->get_attribute( 'style' );
		$p->set_attribute( 'style', rtrim( '--lined-gap:' . esc_attr( $gap ) . ';' . $style, ';' ) );
	}
	return $p->get_updated_html();
}
add_filter( 'render_block_core/group', 'smn_lined_group_gap', 10, 2 );

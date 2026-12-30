<?php
/**
 * Bloque «Plantilla de entrada» (core/post-template) como carrusel slick.
 *
 * Solo se convierte en carrusel la plantilla con el estilo «Carrusel» (.is-style-carousel,
 * registrado en theme.json); el resto se queda en rejilla. Vale para cualquier tipo de página.
 *
 * En un theme de bloques la plantilla se renderiza antes de wp_head, así que slick se
 * encola solo cuando aparece un carrusel.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function smn_post_carousel_mark( $html, $block ) {
	$class = ' ' . ( $block['attrs']['className'] ?? '' ) . ' ';
	if ( false === strpos( $class, ' is-style-carousel ' ) ) {
		return $html;
	}

	$p = new WP_HTML_Tag_Processor( $html );
	if ( ! $p->next_tag( array( 'class_name' => 'wp-block-post-template' ) ) ) {
		return $html;
	}
	$p->add_class( 'aldakin-slick' );

	$ver = wp_get_theme()->get( 'Version' );
	$dir = get_template_directory_uri() . '/assets/js/slick/';
	wp_enqueue_style( 'slick-css', $dir . 'slick.min.css', array(), $ver );
	wp_enqueue_script( 'slick-js', $dir . 'slick.min.js', array( 'jquery' ), $ver, true );
	wp_enqueue_script( 'smn-slick-nav', $dir . 'nav.js', array( 'jquery', 'slick-js' ), $ver, true );
	wp_enqueue_script( 'smn-post-carousel', $dir . 'post-carousel.js', array( 'jquery', 'slick-js', 'smn-slick-nav' ), filemtime( get_template_directory() . '/assets/js/slick/post-carousel.js' ), true );

	return $p->get_updated_html();
}
add_filter( 'render_block_core/post-template', 'smn_post_carousel_mark', 10, 2 );

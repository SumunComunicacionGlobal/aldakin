<?php
/**
 * Bloque de contacto del footer: titular y entradilla variables por contenido.
 *
 * El bloque Fondo (cover #contacto) del template part «footer» enlaza su
 * titular y la entradilla que lo sigue a esta fuente (block bindings). Antes lo
 * hacía el patrón sincronizado «CTA final» (267), que ya muestra sus textos
 * fijos. En cada página se usa, por orden:
 *   1. los campos ACF «CTA final» del contenido (cta_titular / cta_texto);
 *   2. el texto por defecto de su tipo de contenido (smn_cta_defaults(); por
 *      ahora solo las entradas del blog);
 *   3. el texto escrito en el propio bloque del footer (devolviendo null).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Textos por defecto por tipo de contenido. Se pueden cambiar con el filtro
 * 'smn_cta_defaults'.
 */
function smn_cta_defaults() {
	return apply_filters(
		'smn_cta_defaults',
		array(
			'post' => array(
				'titular' => '¿Hablamos de tu planta?',
				'texto'   => 'Si quieres aplicar algo de lo que lees aquí, cuéntanoslo y lo estudiamos contigo.',
			),
		)
	);
}

function smn_cta_binding_value( $source_args ) {
	$key = isset( $source_args['key'] ) ? $source_args['key'] : '';
	if ( ! in_array( $key, array( 'titular', 'texto' ), true ) || is_admin() ) {
		return null;
	}

	$object = get_queried_object();
	if ( ! ( $object instanceof WP_Post ) ) {
		return null;
	}

	$value = get_post_meta( $object->ID, 'cta_' . $key, true );
	if ( is_string( $value ) && '' !== trim( $value ) ) {
		return esc_html( trim( $value ) );
	}

	$defaults = smn_cta_defaults();
	if ( isset( $defaults[ $object->post_type ][ $key ] ) ) {
		return esc_html( $defaults[ $object->post_type ][ $key ] );
	}

	return null;
}

add_action(
	'init',
	function () {
		if ( ! function_exists( 'register_block_bindings_source' ) ) {
			return;
		}
		register_block_bindings_source(
			'aldakin/cta',
			array(
				'label'              => __( 'CTA final (texto por contenido)', 'aldakin' ),
				'get_value_callback' => 'smn_cta_binding_value',
			)
		);
	}
);

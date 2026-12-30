<?php
/**
 * Registra como estilos de bloque las variaciones definidas en
 * theme.json (styles.variations), para que salgan en el editor
 * y WordPress genere su CSS (colores) en el front.
 *
 * @package aldakin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'init',
	function () {
		// Se lee el archivo tal cual: WordPress reparte estas variaciones por bloque al procesarlo.
		$data       = wp_json_file_decode( get_theme_file_path( 'theme.json' ), array( 'associative' => true ) );
		$variations = $data['styles']['variations'] ?? array();
		$registry   = WP_Block_Styles_Registry::get_instance();

		foreach ( $variations as $name => $variation ) {
			if ( empty( $variation['blockTypes'] ) ) {
				continue;
			}
			foreach ( (array) $variation['blockTypes'] as $block_type ) {
				if ( $registry->is_registered( $block_type, $name ) ) {
					continue;
				}
				register_block_style(
					$block_type,
					array(
						'name'  => $name,
						'label' => $variation['title'] ?? $name,
					)
				);
			}
		}
	},
	9
);

/**
 * Estilos usados por los contenidos creados desde Copydoc.
 */
add_action(
	'init',
	function () {
		$theme_variations = wp_json_file_decode( get_theme_file_path( 'theme.json' ), array( 'associative' => true ) );
		$group_variations = $theme_variations['styles']['blocks']['core/group']['variations'] ?? array();
		$registry         = WP_Block_Styles_Registry::get_instance();
		$group_styles     = array(
			'section-dark'    => array( __( 'Sección oscura', 'smn' ), array( 'color' => array( 'background' => 'var(--wp--preset--color--secondary-100, #131f2a)', 'text' => '#ffffff' ) ) ),
			'section-primary' => array( __( 'Sección color primario', 'smn' ), array( 'color' => array( 'background' => 'var(--wp--preset--color--primary, #2a8a56)', 'text' => '#ffffff' ) ) ),
			'section-alt'     => array( __( 'Sección gris', 'smn' ), array( 'color' => array( 'background' => 'var(--wp--preset--color--neutral-10, #f0f1f2)' ) ) ),
			'card'            => array( __( 'Tarjeta', 'smn' ), array( 'color' => array( 'background' => 'var(--wp--preset--color--primary-10, #e9eded)' ) ) ),
		);
		foreach ( $group_styles as $name => $style ) {
			if ( $registry->is_registered( 'core/group', $name ) ) {
				continue;
			}
			$args = array(
				'name'  => $name,
				'label' => $style[0],
			);
			if ( empty( $group_variations[ $name ] ) ) {
				$args['style_data'] = $style[1];
			}
			register_block_style( 'core/group', $args );
		}

		$styles = array(
			'core/paragraph' => array(
				'sumun-eyebrow' => __( 'Eyebrow', 'smn' ),
				'sumun-chip'    => __( 'Chip', 'smn' ),
				'sumun-link'    => __( 'Enlace con flecha', 'smn' ),
				'live-dot'      => __( 'Punto en vivo', 'smn' ),
			),
			'core/list'      => array(
				'sumun-plus'    => __( 'Lista con +', 'smn' ),
				'sumun-plain'   => __( 'Lista limpia', 'smn' ),
				'sumun-links'   => __( 'Lista de enlaces', 'smn' ),
				'sumun-anchors' => __( 'Menú de anclas', 'smn' ),
				'sumun-chain'   => __( 'Cadena de valor', 'smn' ),
			),
			'core/table'     => array(
				'sumun-specs' => __( 'Ficha técnica', 'smn' ),
			),
		);
		foreach ( $styles as $block_type => $block_styles ) {
			foreach ( $block_styles as $name => $label ) {
				if ( $registry->is_registered( $block_type, $name ) ) {
					continue;
				}
				register_block_style(
					$block_type,
					array(
						'name'  => $name,
						'label' => $label,
					)
				);
			}
		}
	},
	11
);

add_action(
	'init',
	function () {
		$registry = WP_Block_Styles_Registry::get_instance();
		foreach ( array( 'core/image', 'core/post-featured-image', 'core/video', 'core/youtube', 'core/cover', 'core/embed' ) as $block_type ) {
			if ( $registry->is_registered( $block_type, 'framed' ) ) {
				continue;
			}
			register_block_style(
				$block_type,
				array(
					'name'  => 'framed',
					'label' => __( 'Con marco', 'aldakin' ),
				)
			);
		}
	}
);

// Separador «Ancho con cruces»: línea verde a todo el ancho con «+» repartidas (divisor decorativo del diseño).
// El estilo «Ancho» de core lleva solo las cruces de los extremos (sass/components/_separator.scss).
add_action(
	'init',
	function () {
		register_block_style(
			'core/separator',
			array(
				'name'  => 'wide-plus',
				'label' => __( 'Ancho con cruces', 'aldakin' ),
			)
		);
		register_block_style(
			'core/separator',
			array(
				'name'  => 'grid-plus',
				'label' => __( 'Retícula con cruces', 'aldakin' ),
			)
		);
		register_block_style(
			'core/separator',
			array(
				'name'  => 'plus-row',
				'label' => __( 'Fila de cruces', 'aldakin' ),
			)
		);
		register_block_style(
			'core/separator',
			array(
				'name'  => 'ends-plus',
				'label' => __( 'Cruces en los extremos', 'aldakin' ),
			)
		);
	}
);

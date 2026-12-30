<?php
/**
 * Enqueue scripts
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

 function smn_scripts() {

	$theme_version = wp_get_theme()->get( 'Version' );

	wp_enqueue_script( 'jquery' );
	wp_enqueue_script( 'smn-js', get_template_directory_uri() . '/assets/js/smn.min.js', array(), filemtime( get_template_directory() . '/assets/js/smn.min.js' ), true );

	if ( is_singular() && has_block( 'cb/carousel' ) ) {
		wp_enqueue_style( 'slick-css', get_template_directory_uri() . '/assets/js/slick/slick.min.css', array(), $theme_version );
		wp_enqueue_script( 'slick-js', get_template_directory_uri() . '/assets/js/slick/slick.min.js', array( 'jquery' ), $theme_version, true );
		wp_enqueue_script( 'smn-slick-nav', get_template_directory_uri() . '/assets/js/slick/nav.js', array( 'jquery', 'slick-js' ), $theme_version, true );
		wp_enqueue_script( 'slick-init-js', get_template_directory_uri() . '/assets/js/slick/init.js', array( 'jquery', 'slick-js', 'smn-slick-nav' ), $theme_version, true );
	}

}
add_action( 'wp_enqueue_scripts', 'smn_scripts' );

/**
 * Divisiones de la home: GSAP + ScrollTrigger solo donde está el bloque.
 * Mismos handles que theme_gsap_script() para no cargarlos dos veces.
 */
function smn_divisiones_script() {
	$post = is_singular() ? get_post() : null;
	if ( ! $post || false === strpos( $post->post_content, 'aldakin-div__cols' ) ) {
		return;
	}
	wp_enqueue_script( 'gsap-js', 'https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/gsap.min.js', array(), '3.13.0', true );
	wp_enqueue_script( 'gsap-st', 'https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/ScrollTrigger.min.js', array( 'gsap-js' ), '3.13.0', true );
	wp_enqueue_script( 'smn-divisiones', get_template_directory_uri() . '/assets/js/divisiones.js', array( 'gsap-js', 'gsap-st' ), filemtime( get_template_directory() . '/assets/js/divisiones.js' ), true );
}
add_action( 'wp_enqueue_scripts', 'smn_divisiones_script' );

/**
 * Enlaces «?servicio=…#contacto»: preseleccionan el servicio en el formulario
 * del footer. Solo en las páginas cuyo contenido tiene uno de esos enlaces.
 */
function smn_servicio_preselect_script() {
	$post = is_singular() ? get_post() : null;
	if ( ! $post || false === strpos( $post->post_content, 'servicio=' ) ) {
		return;
	}
	wp_enqueue_script( 'smn-servicio-preselect', get_template_directory_uri() . '/assets/js/servicio-preselect.js', array(), filemtime( get_template_directory() . '/assets/js/servicio-preselect.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
}
add_action( 'wp_enqueue_scripts', 'smn_servicio_preselect_script' );

/**
 * Barra de anclas sticky: scroll horizontal, sección activa y desfase de las anclas.
 * Solo en las páginas que tienen la sección .aldakin-anclas-sec.
 */
function smn_anclas_script() {
	$post = is_singular() ? get_post() : null;
	if ( ! $post || false === strpos( $post->post_content, 'aldakin-anclas-sec' ) ) {
		return;
	}
	wp_enqueue_script( 'smn-anclas', get_template_directory_uri() . '/assets/js/anclas.js', array(), filemtime( get_template_directory() . '/assets/js/anclas.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
}
add_action( 'wp_enqueue_scripts', 'smn_anclas_script' );

/**
 * Oculta las marcas de contenido Copydoc cuando la opción lo solicita.
 */
function smn_copydoc_hide_flags() {
	if ( ! function_exists( 'sumun_copydoc_enqueue' ) && ! is_admin() && ! get_option( 'sumun_copydoc_show_flags', 1 ) ) {
		wp_add_inline_style( 'smn-style', '.sumun-flag{display:none}' );
	}
}
add_action( 'wp_enqueue_scripts', 'smn_copydoc_hide_flags' );

function smn_copydoc_enqueue_script() {
	if ( function_exists( 'sumun_copydoc_enqueue' ) ) {
		return;
	}

	$script_path = get_template_directory() . '/assets/js/sumun-copydoc.js';
	wp_enqueue_script(
		'sumun-copydoc',
		get_template_directory_uri() . '/assets/js/sumun-copydoc.js',
		array(),
		filemtime( $script_path ),
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'smn_copydoc_enqueue_script' );

/** 
* Gutenberg scripts
*/
function smn_gutenberg_scripts() {

	wp_enqueue_script(
		'be-editor', 
		get_stylesheet_directory_uri() . '/assets/js/editor.js', 
		array( 'wp-blocks', 'wp-dom', 'wp-dom-ready', 'wp-edit-post' ), 
		filemtime( get_stylesheet_directory() . '/assets/js/editor.js' ),
		true
	);
}
add_action( 'enqueue_block_editor_assets', 'smn_gutenberg_scripts' );

/**
 * GSAP script in WordPress
*/
// wp_enqueue_script( $handle, $src, $deps, $ver, $in_footer );
function theme_gsap_script(){
    // The core GSAP library
    wp_enqueue_script( 'gsap-js', 'https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/gsap.min.js', array(), false, true );
    // ScrollTrigger - with gsap.js passed as a dependency
    wp_enqueue_script( 'gsap-st', 'https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/ScrollTrigger.min.js', array('gsap-js'), false, true );
    // Your animation code file - with gsap.js and gsap-st passed as a dependency
    wp_enqueue_script( 'gsap-js2', get_template_directory_uri() . '/assets/js/gsap.js', array('gsap-js', 'gsap-st'), false, true );
}

// add_action( 'wp_enqueue_scripts', 'theme_gsap_script' );




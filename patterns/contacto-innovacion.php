<?php
/**
 * Title: Contacto con sedes y formulario
 * Slug: aldakin/contacto
 * Categories: aldakin
 * Description: Sección clara con divisores decorativos, texto, sedes en píldoras y tarjeta blanca con el formulario de contacto.
 * Keywords: contacto, formulario, sedes
 * Viewport Width: 1440
 *
 * @package smn
 */

$smn_sede = static function ( $path, $label ) {
	return '<!-- wp:group {"layout":{"type":"flex"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-badge-outline"} -->' . "\n" . '<p class="is-style-badge-outline"><a href="' . esc_url( home_url( $path ) ) . '">' . esc_html( $label ) . '</a></p>' . "\n" . '<!-- /wp:paragraph --></div>
<!-- /wp:group -->';
};
?>
<!-- wp:group {"metadata":{"name":"Contacto"},"anchor":"contacto","align":"full","className":"is-style-section-light aldakin-contacto","layout":{"type":"constrained"}} -->
<div id="contacto" class="wp-block-group alignfull is-style-section-light aldakin-contacto"><!-- wp:separator {"className":"is-style-wide-plus"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide-plus"/>
<!-- /wp:separator -->

<!-- wp:columns {"style":{"spacing":{"margin":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns" style="margin-top:var(--wp--preset--spacing--60);margin-bottom:var(--wp--preset--spacing--60)"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"layout":{"type":"flex"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-badge-outline"} -->
<p class="is-style-badge-outline">Innovación</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:heading {"fontSize":"heading-2"} -->
<h2 class="wp-block-heading has-heading-2-font-size">En ALDAKIN, la responsabilidad no nos quema.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"big"} -->
<p class="has-big-font-size">Cuéntanos qué necesitas. Te respondemos en menos de 24 horas con una propuesta técnica clara.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"caption","style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
<p class="has-caption-font-size" style="margin-top:var(--wp--preset--spacing--30)">Nuestras sedes</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"aldakin-contacto__sedes","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group aldakin-contacto__sedes"><?php echo $smn_sede( '/contacto-alsasua/', 'Alsasua' ) . "\n\n" . $smn_sede( '/contacto-vitoria/', 'Vitoria' ) . "\n\n" . $smn_sede( '/contacto-guipuzcoa/', 'Andoain' ) . "\n\n" . $smn_sede( '/contacto-pamplona/', 'Pamplona' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"aldakin-form-card","layout":{"type":"default"}} -->
<div class="wp-block-group aldakin-form-card"><!-- wp:shortcode -->
[contact-form-7 id="224" title="Contacto"]
<!-- /wp:shortcode --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:separator {"className":"is-style-wide-plus"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide-plus"/>
<!-- /wp:separator --></div>
<!-- /wp:group -->

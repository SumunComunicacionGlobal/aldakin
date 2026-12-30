<?php
/**
 * Title: Contacto sobre foto oscura
 * Slug: aldakin/contacto-oscuro
 * Categories: aldakin
 * Description: Titular y sedes a la izquierda; formulario de contacto en tarjeta translúcida a la derecha.
 * Keywords: contacto, formulario, oscuro
 * Viewport Width: 1440
 *
 * @package smn
 */

?>
<!-- wp:cover {"url":"<?php echo esc_url( wp_get_attachment_url( 1545 ) ); ?>","id":1545,"dimRatio":80,"overlayColor":"secondary-100","isUserOverlayColor":true,"align":"full","className":"aldakin-contacto--oscuro","layout":{"type":"constrained"},"anchor":"contacto"} -->
<div id="contacto" class="wp-block-cover alignfull aldakin-contacto--oscuro"><img class="wp-block-cover__image-background wp-image-1545" alt="" src="<?php echo esc_url( wp_get_attachment_url( 1545 ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-secondary-100-background-color has-background-dim-80 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:columns {"className":"aldakin-contacto__cols"} -->
<div class="wp-block-columns aldakin-contacto__cols"><!-- wp:column {"width":"45%"} -->
<div class="wp-block-column" style="flex-basis:45%"><!-- wp:group {"layout":{"type":"flex"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-badge-outline"} -->
<p class="is-style-badge-outline">Metodología y procesos</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:heading {"fontSize":"heading-2"} -->
<h2 class="wp-block-heading has-heading-2-font-size">En ALDAKIN, la responsabilidad no nos quema.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Cuéntanos qué necesitas. Te responderemos en menos de 24 horas con una propuesta técnica clara, porque la experiencia, el conocimiento y la investigación aplicada nos dan la seguridad de asumir responsabilidades que otros evitan.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-inline-links aldakin-pills"} -->
<ul class="wp-block-list is-style-inline-links aldakin-pills"><!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/contacto-alsasua/' ) ); ?>">Alsasua</a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/contacto-vitoria/' ) ); ?>">Vitoria</a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/contacto-guipuzcoa/' ) ); ?>">Andoain</a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/contacto-pamplona/' ) ); ?>">Pamplona</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:separator {"className":"is-style-grid-plus"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-grid-plus"/>
<!-- /wp:separator --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"55%"} -->
<div class="wp-block-column" style="flex-basis:55%"><!-- wp:group {"className":"aldakin-form-card aldakin-form-card--glass","layout":{"type":"default"}} -->
<div class="wp-block-group aldakin-form-card aldakin-form-card--glass"><!-- wp:shortcode -->
[contact-form-7 id="224" title="Contacto"]
<!-- /wp:shortcode --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div></div>
<!-- /wp:cover -->

<?php
/**
 * Title: Imagen y texto sobre fondo oscuro
 * Slug: aldakin/donde-estamos
 * Categories: aldakin
 * Description: Foto enmarcada a la izquierda y texto con sedes y botón a la derecha. Sirve para «Dónde estamos» y «Cómo llegar».
 * Keywords: donde estamos, como llegar, sedes, mapa
 * Viewport Width: 1440
 *
 * @package smn
 */

?>
<!-- wp:cover {"url":"<?php echo esc_url( wp_get_attachment_url( 406 ) ); ?>","id":406,"dimRatio":60,"overlayColor":"secondary-100","isUserOverlayColor":true,"align":"full","className":"aldakin-oscuro","layout":{"type":"constrained"},"anchor":"donde-estamos"} -->
<div id="donde-estamos" class="wp-block-cover alignfull aldakin-oscuro"><img class="wp-block-cover__image-background wp-image-406" alt="" src="<?php echo esc_url( wp_get_attachment_url( 406 ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-secondary-100-background-color has-background-dim-60 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:columns {"className":"aldakin-oscuro__cols"} -->
<div class="wp-block-columns aldakin-oscuro__cols"><!-- wp:column {"width":"50%"} -->
<div class="wp-block-column" style="flex-basis:50%"><!-- wp:image {"id":1546,"sizeSlug":"full","linkDestination":"none","className":"is-style-framed"} -->
<figure class="wp-block-image size-full is-style-framed"><img class="wp-image-1546" src="<?php echo esc_url( wp_get_attachment_url( 1546 ) ); ?>" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"50%"} -->
<div class="wp-block-column" style="flex-basis:50%"><!-- wp:group {"layout":{"type":"flex"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-badge-outline"} -->
<p class="is-style-badge-outline">Cobertura</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:heading {"fontSize":"heading-2"} -->
<h2 class="wp-block-heading has-heading-2-font-size">Dónde estamos</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Con sede central en Alsasua y delegaciones en Navarra, Álava y Gipuzkoa, damos servicio en el norte peninsular y proyectamos fuera de España.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Hemos llevado proyectos fuera de España, como el de Proquinal en Costa Rica. [DATO A CONFIRMAR] ámbito geográfico real.</p>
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

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline-icon-arrow"} -->
<div class="wp-block-button is-style-outline-icon-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contacto-alsasua/' ) ); ?>">Ver sedes y contacto</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div></div>
<!-- /wp:cover -->

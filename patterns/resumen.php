<?php
/**
 * Title: Home · Resumen (quiénes somos)
 * Slug: aldakin/resumen
 * Categories: aldakin
 * Description: Dos columnas con titular y texto, foto enmarcada y nota de entidad superpuesta.
 * Keywords: resumen, quienes somos
 * Viewport Width: 1440
 *
 * @package smn
 */

?>
<!-- wp:group {"metadata":{"name":"Resumen"},"align":"full","className":"is-style-section-white aldakin-resumen","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-section-white aldakin-resumen"><!-- wp:columns {"className":"aldakin-resumen__cols"} -->
<div class="wp-block-columns aldakin-resumen__cols"><!-- wp:column {"width":"45%"} -->
<div class="wp-block-column" style="flex-basis:45%"><!-- wp:group {"layout":{"type":"flex"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-badge-outline"} -->
<p class="is-style-badge-outline">Quiénes somos</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:heading {"fontSize":"heading-2"} -->
<h2 class="wp-block-heading has-heading-2-font-size">Tolerancia cero a la improvisación.</h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"55%"} -->
<div class="wp-block-column" style="flex-basis:55%"><!-- wp:paragraph {"fontSize":"big"} -->
<p class="has-big-font-size">Una parada de línea, una instalación mal resuelta o una máquina que no rinde cuestan más que cualquier proyecto bien hecho. Por eso trabajamos con rigor desde el primer plano hasta la puesta en marcha, y nos quedamos después. La responsabilidad no nos quema: la asumimos de principio a fin.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline-icon-arrow"} -->
<div class="wp-block-button is-style-outline-icon-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/quienes-somos/' ) ); ?>">Conoce quiénes somos</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:image {"id":1547,"sizeSlug":"full","linkDestination":"none","className":"aldakin-resumen__foto"} -->
<figure class="wp-block-image size-full aldakin-resumen__foto"><img class="wp-image-1547" src="<?php echo esc_url( wp_get_attachment_url( 1547 ) ); ?>" alt="Sede de ALDAKIN en Alsasua"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"aldakin-resumen__nota"} -->
<p class="aldakin-resumen__nota">ALDAKIN es una ingeniería industrial fundada en 1987 en Alsasua (Navarra), con sedes en Vitoria, Andoain y Pamplona, especializada en ingeniería eléctrica, automatización y robótica, cuadros eléctricos y mantenimiento industrial.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

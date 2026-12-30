<?php
/**
 * Title: Sede · Qué hacemos desde la sede
 * Slug: aldakin/sede-servicios
 * Categories: aldakin
 * Description: Foto enmarcada y texto con la lista de servicios con «+».
 * Keywords: sede, servicios
 * Viewport Width: 1440
 *
 * @package smn
 */

?>
<!-- wp:group {"metadata":{"name":"Qué hacemos desde la sede"},"align":"full","className":"is-style-section-white aldakin-lista","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-section-white aldakin-lista"><!-- wp:columns {"className":"aldakin-lista__cols"} -->
<div class="wp-block-columns aldakin-lista__cols"><!-- wp:column {"width":"50%"} -->
<div class="wp-block-column" style="flex-basis:50%"><!-- wp:image {"id":1546,"sizeSlug":"full","linkDestination":"none","className":"is-style-framed"} -->
<figure class="wp-block-image size-full is-style-framed"><img class="wp-image-1546" src="<?php echo esc_url( wp_get_attachment_url( 1546 ) ); ?>" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"50%"} -->
<div class="wp-block-column" style="flex-basis:50%"><!-- wp:group {"layout":{"type":"flex"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-badge-outline"} -->
<p class="is-style-badge-outline">Servicios</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:heading {"fontSize":"heading-2"} -->
<h2 class="wp-block-heading has-heading-2-font-size">Qué hacemos desde Alsasua</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Es el origen y el centro del grupo. Desde aquí coordinamos nuestras cuatro líneas de servicio y llevamos la ingeniería eléctrica a toda la zona norte de España.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-plus-list"} -->
<ul class="wp-block-list is-style-plus-list"><!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/servicio/ingenieria-electrica/' ) ); ?>">Ingeniería eléctrica e instalaciones</a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/servicio/automatizacion-robotica/' ) ); ?>">Automatización y robótica</a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/servicio/mantenimiento-industrial/' ) ); ?>">Mantenimiento industrial</a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/servicio/cuadros-electricos/' ) ); ?>">Cuadros eléctricos</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<?php
/**
 * Title: Home · Innovación
 * Slug: aldakin/innovacion-home
 * Categories: aldakin
 * Description: Texto de I+D con botón y proyecto destacado con métricas.
 * Keywords: innovacion, i+d, destacado
 * Viewport Width: 1440
 *
 * @package smn
 */

?>
<!-- wp:group {"metadata":{"name":"Innovación"},"align":"full","className":"is-style-section-white aldakin-innovacion","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-section-white aldakin-innovacion"><!-- wp:separator {"className":"is-style-wide"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide"/>
<!-- /wp:separator -->

<!-- wp:columns {"className":"aldakin-innovacion__cols"} -->
<div class="wp-block-columns aldakin-innovacion__cols"><!-- wp:column {"width":"45%"} -->
<div class="wp-block-column" style="flex-basis:45%"><!-- wp:group {"layout":{"type":"flex"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-badge-outline"} -->
<p class="is-style-badge-outline">Innovación</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:heading {"fontSize":"heading-2"} -->
<h2 class="wp-block-heading has-heading-2-font-size">Investigación aplicada:<br><strong>la innovación que se vuelve predecible</strong></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"big"} -->
<p class="has-big-font-size">Desarrollamos proyectos de I+D con apoyo de programas de financiación [DATO A CONFIRMAR]: programas, para llevar a la planta soluciones medidas y probadas.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-icon-arrow"} -->
<div class="wp-block-button is-style-icon-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/innovacion/' ) ); ?>">Ver proyectos de I+D</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:group {"className":"aldakin-innovacion__otros","layout":{"type":"default"}} -->
<div class="wp-block-group aldakin-innovacion__otros"><!-- wp:paragraph {"fontSize":"big"} -->
<p class="has-big-font-size"><strong>Otros proyectos</strong></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-inline-links aldakin-pills"} -->
<ul class="wp-block-list is-style-inline-links aldakin-pills"><!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/innovacion/' ) ); ?>">Greenbot</a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/innovacion/' ) ); ?>">Errobot</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"55%"} -->
<div class="wp-block-column" style="flex-basis:55%"><!-- wp:group {"className":"aldakin-destacado","layout":{"type":"default"}} -->
<div class="wp-block-group aldakin-destacado"><!-- wp:image {"id":1548,"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img class="wp-image-1548" src="<?php echo esc_url( wp_get_attachment_url( 1548 ) ); ?>" alt="Célula robótica Fibremach"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"aldakin-destacado__cabecera","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group aldakin-destacado__cabecera"><!-- wp:paragraph {"className":"is-style-chip"} -->
<p class="is-style-chip">Proyecto destacado</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"aldakin-destacado__nombre","fontSize":"heading-3"} -->
<p class="aldakin-destacado__nombre has-heading-3-font-size"><a href="<?php echo esc_url( home_url( '/proyecto/sistema-robotico-fibremach/' ) ); ?>">Fibremach</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p>Mecanizado robótico de composites con ±0,090 mm de precisión, un 22 % menos de energía y un 98 % menos de polvo; hasta un 68 % más económico que una fresadora.</p>
<!-- /wp:paragraph -->

<!-- wp:columns {"className":"aldakin-destacado__metricas"} -->
<div class="wp-block-columns aldakin-destacado__metricas"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"aldakin-destacado__cifra","fontSize":"heading-3"} -->
<p class="aldakin-destacado__cifra has-heading-3-font-size">±0,090 <small>mm</small></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"aldakin-destacado__caption"} -->
<p class="aldakin-destacado__caption">Precisión</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"aldakin-destacado__cifra","fontSize":"heading-3"} -->
<p class="aldakin-destacado__cifra has-heading-3-font-size">22 %</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"aldakin-destacado__caption"} -->
<p class="aldakin-destacado__caption">Menos de energía</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"aldakin-destacado__cifra","fontSize":"heading-3"} -->
<p class="aldakin-destacado__cifra has-heading-3-font-size">98 %</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"aldakin-destacado__caption"} -->
<p class="aldakin-destacado__caption">Menos de polvo</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:separator {"className":"is-style-wide"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide"/>
<!-- /wp:separator --></div>
<!-- /wp:group -->

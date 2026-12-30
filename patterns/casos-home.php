<?php
/**
 * Title: Home · Casos (destacado + 2)
 * Slug: aldakin/casos-home
 * Categories: aldakin
 * Description: Tres proyectos: el primero a todo el ancho en verde y dos más en azul. El orden sale del campo «Orden» de cada proyecto.
 * Keywords: casos, proyectos, home
 * Viewport Width: 1440
 *
 * @package smn
 */

?>
<!-- wp:group {"metadata":{"name":"Casos"},"align":"full","className":"is-style-section-white aldakin-casos","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-section-white aldakin-casos"><!-- wp:group {"className":"aldakin-titulo","layout":{"type":"default"}} -->
<div class="wp-block-group aldakin-titulo"><!-- wp:group {"layout":{"type":"flex"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-badge-outline"} -->
<p class="is-style-badge-outline">Casos</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:heading {"fontSize":"heading-2"} -->
<h2 class="wp-block-heading has-heading-2-font-size">Resultados, no promesas</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":41,"query":{"perPage":3,"pages":0,"offset":0,"postType":"proyecto","order":"asc","orderBy":"menu_order","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"aldakin-casos-home aldakin-listado"} -->
<div class="wp-block-query aldakin-casos-home aldakin-listado"><!-- wp:post-template {"className":"aldakin-cards","layout":{"type":"grid","columnCount":2}} -->
<!-- wp:group {"className":"is-style-card-dark","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card-dark"><!-- wp:post-featured-image {"sizeSlug":"large"} /-->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:post-terms {"term":"linea-servicio"} /-->

<!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:post-excerpt {"excerptLength":24} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-icon-arrow"} -->
<div class="wp-block-button is-style-icon-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/proyectos/' ) ); ?>">Ver todos los proyectos</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

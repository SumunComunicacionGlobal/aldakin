<?php
/**
 * Title: Casos de éxito (proyectos)
 * Slug: aldakin/casos
 * Categories: aldakin
 * Description: Sección blanca con los tres últimos proyectos en tarjetas oscuras y botón a Proyectos.
 * Keywords: proyectos, casos, query
 * Viewport Width: 1440
 *
 * @package smn
 */

?>
<!-- wp:group {"align":"full","className":"is-style-section-white aldakin-casos","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-section-white aldakin-casos"><!-- wp:group {"layout":{"type":"flex"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-badge-outline"} -->
<p class="is-style-badge-outline">Casos de éxito</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:heading {"fontSize":"heading-2"} -->
<h2 class="wp-block-heading has-heading-2-font-size">Instalaciones que funcionan</h2>
<!-- /wp:heading -->

<!-- wp:query {"queryId":11,"query":{"perPage":3,"pages":0,"offset":0,"postType":"proyecto","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}}} -->
<div class="wp-block-query" style="margin-top:var(--wp--preset--spacing--60)"><!-- wp:post-template {"className":"aldakin-cards","layout":{"type":"grid","columnCount":3}} -->
<!-- wp:group {"className":"is-style-card-dark","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card-dark"><!-- wp:post-featured-image {"sizeSlug":"large"} /-->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:post-excerpt {"excerptLength":24} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--60)"><!-- wp:button {"className":"is-style-icon-arrow"} -->
<div class="wp-block-button is-style-icon-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/proyectos/' ) ); ?>">Saber más</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

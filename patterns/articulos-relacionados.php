<?php
/**
 * Title: Artículos relacionados
 * Slug: aldakin/articulos-relacionados
 * Categories: aldakin
 * Description: Tres artículos recientes en tarjetas.
 * Keywords: relacionados, blog
 * Viewport Width: 1440
 * Inserter: no
 *
 * @package smn
 */

?>
<!-- wp:group {"align":"full","className":"is-style-section-light","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-section-light"><!-- wp:group {"layout":{"type":"flex"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-badge-outline"} -->
<p class="is-style-badge-outline">Sigue leyendo</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:heading {"fontSize":"heading-2"} -->
<h2 class="wp-block-heading has-heading-2-font-size">Artículos relacionados</h2>
<!-- /wp:heading -->

<!-- wp:query {"queryId":23,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false,"taxQuery":null},"className":"aldakin-relacionados"} -->
<div class="wp-block-query aldakin-relacionados"><!-- wp:post-template {"className":"aldakin-cards","layout":{"type":"grid","columnCount":3}} -->
<!-- wp:group {"className":"is-style-card-dark","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card-dark"><!-- wp:post-featured-image {"sizeSlug":"large"} /-->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:post-terms {"term":"category"} /-->

<!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:post-date {"format":"j M Y","fontSize":"small"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
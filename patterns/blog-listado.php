<?php
/**
 * Title: Listado del blog (destacado y rejilla)
 * Slug: aldakin/blog-listado
 * Categories: aldakin
 * Description: Últimas entradas: la primera a todo el ancho y el resto en rejilla de tarjetas de color por categoría.
 * Keywords: blog, actualidad, listado
 * Viewport Width: 1440
 *
 * @package smn
 */

?>
<!-- wp:group {"align":"full","className":"is-style-section-light","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-section-light"><!-- wp:group {"layout":{"type":"flex"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-badge-outline"} -->
<p class="is-style-badge-outline">Blog</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:heading {"fontSize":"heading-2"} -->
<h2 class="wp-block-heading has-heading-2-font-size">Lo último que hemos publicado</h2>
<!-- /wp:heading -->

<!-- wp:query {"queryId":22,"query":{"perPage":7,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"aldakin-listado aldakin-posts-destacado"} -->
<div class="wp-block-query aldakin-listado aldakin-posts-destacado"><!-- wp:post-template {"className":"aldakin-cards","layout":{"type":"grid","columnCount":3}} -->
<!-- wp:group {"className":"is-style-card-dark","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card-dark"><!-- wp:post-featured-image {"sizeSlug":"large"} /-->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:post-terms {"term":"category"} /-->

<!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:post-date {"format":"j M Y","fontSize":"small"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"paginationArrow":"arrow","layout":{"type":"flex","justifyContent":"center"}} -->
<!-- wp:query-pagination-previous {"label":"Anterior"} /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next {"label":"Siguiente"} /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p>Todavía no hay contenido publicado aquí.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
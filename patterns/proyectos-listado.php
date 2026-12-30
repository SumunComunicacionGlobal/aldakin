<?php
/**
 * Title: Listado de proyectos (filtro y rejilla)
 * Slug: aldakin/proyectos-listado
 * Categories: aldakin
 * Description: Filtro por línea de servicio y rejilla de proyectos en tarjetas de color por servicio, con «Cargar más».
 * Keywords: proyectos, listado, filtro
 * Viewport Width: 1440
 *
 * @package smn
 */

?>
<!-- wp:group {"align":"full","className":"is-style-section-white aldakin-filtros","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-section-white aldakin-filtros"><!-- wp:group {"className":"aldakin-filtros__row","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group aldakin-filtros__row"><!-- wp:paragraph {"fontSize":"caption"} -->
<p class="has-caption-font-size">SERVICIO</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-chips"} -->
<ul class="wp-block-list is-style-chips"><!-- wp:list-item {"className":"aldakin-chip-todos"} -->
<li class="aldakin-chip-todos"><a href="<?php echo esc_url( home_url( '/proyectos/' ) ); ?>">Todos</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:categories {"taxonomy":"linea-servicio","className":"is-style-chips"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"is-style-section-light","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-section-light"><!-- wp:group {"layout":{"type":"flex"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-badge-outline"} -->
<p class="is-style-badge-outline">Casos</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:heading {"fontSize":"heading-2"} -->
<h2 class="wp-block-heading has-heading-2-font-size">Casos de éxito</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"big"} -->
<p class="has-big-font-size">Filtra por servicio para ver los proyectos más cercanos a tu reto.</p>
<!-- /wp:paragraph -->

<!-- wp:query {"queryId":21,"query":{"perPage":9,"pages":0,"offset":0,"postType":"proyecto","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"aldakin-listado"} -->
<div class="wp-block-query aldakin-listado"><!-- wp:post-template {"className":"aldakin-cards","layout":{"type":"grid","columnCount":3}} -->
<!-- wp:group {"className":"is-style-card-dark","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card-dark"><!-- wp:post-featured-image {"sizeSlug":"large"} /-->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:post-terms {"term":"linea-servicio"} /-->

<!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"core/post-meta","args":{"key":"ubicacion"}}}}} -->
<p></p>
<!-- /wp:paragraph --></div>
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
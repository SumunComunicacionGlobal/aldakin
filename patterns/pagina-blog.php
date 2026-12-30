<?php
/**
 * Title: Página del blog (Recursos)
 * Slug: aldakin/pagina-blog
 * Categories: aldakin
 * Template Types: home
 * Description: Contenido de la página de entradas (/noticias/): cabecera, categorías enlazadas, listado de entradas con paginación, descargable, cierre y CTA final sincronizado.
 * Keywords: blog, noticias, recursos
 * Viewport Width: 1440
 *
 * @package smn
 */

?>
<!-- wp:cover {"useFeaturedImage":true,"dimRatio":90,"overlayColor":"secondary-100","isUserOverlayColor":true,"align":"full","className":"aldakin-hero aldakin-hero--dark","layout":{"type":"default"}} -->
<div class="wp-block-cover alignfull aldakin-hero aldakin-hero--dark"><span aria-hidden="true" class="wp-block-cover__background has-secondary-100-background-color has-background-dim-90 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:breadcrumbs {"className":"is-style-plus"} /-->

<!-- wp:heading {"level":1,"className":"aldakin-hero__title","fontSize":"display"} -->
<h1 class="wp-block-heading aldakin-hero__title has-display-font-size">Recursos técnicos para una industria más capaz</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"aldakin-hero__lead","fontSize":"big"} -->
<p class="aldakin-hero__lead has-big-font-size">Guías, artículos y novedades para quienes deciden, mantienen y diseñan la industria. Contenido técnico, sin ruido comercial.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-icon-arrow"} -->
<div class="wp-block-button is-style-icon-arrow"><a class="wp-block-button__link wp-element-button" href="#descargables">Ver descargables</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"metadata":{"name":"Categorías"},"anchor":"categorias","align":"full","className":"is-style-section-white","layout":{"type":"constrained"}} -->
<div id="categorias" class="wp-block-group alignfull is-style-section-white"><!-- wp:group {"className":"aldakin-titulo","layout":{"type":"default"}} -->
<div class="wp-block-group aldakin-titulo"><!-- wp:heading {"fontSize":"heading-2"} -->
<h2 class="wp-block-heading has-heading-2-font-size">Elige por dónde empezar</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"aldakin-cards aldakin-cards--enlace","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}},"layout":{"type":"grid","columnCount":3}} -->
<div class="wp-block-group aldakin-cards aldakin-cards--enlace" style="margin-top:var(--wp--preset--spacing--60)"><!-- wp:group {"className":"is-style-card-dark","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card-dark"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"fontSize":"heading-4"} -->
<h3 class="wp-block-heading has-heading-4-font-size"><a href="<?php echo esc_url( home_url( '/categoria/guias-articulos/' ) ); ?>">Guías técnicas y artículos</a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">Checklists y análisis para responsables de planta y mantenimiento.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card-dark","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card-dark"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"fontSize":"heading-4"} -->
<h3 class="wp-block-heading has-heading-4-font-size"><a href="<?php echo esc_url( home_url( '/categoria/proyectos-subvencionados/' ) ); ?>">I+D subvencionado</a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">Proyectos con apoyo público y su evolución.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card-dark","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card-dark"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"fontSize":"heading-4"} -->
<h3 class="wp-block-heading has-heading-4-font-size"><a href="<?php echo esc_url( home_url( '/categoria/actualidad/' ) ); ?>">Actualidad ALDAKIN</a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">Noticias, premios y hitos del grupo.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Últimas entradas"},"anchor":"ultimos-articulos","align":"full","className":"is-style-section-light","layout":{"type":"constrained"}} -->
<div id="ultimos-articulos" class="wp-block-group alignfull is-style-section-light"><!-- wp:heading {"fontSize":"heading-2"} -->
<h2 class="wp-block-heading has-heading-2-font-size">Lo último que hemos publicado</h2>
<!-- /wp:heading -->

<!-- wp:query {"queryId":33,"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"className":"aldakin-listado","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}}} -->
<div class="wp-block-query aldakin-listado" style="margin-top:var(--wp--preset--spacing--60)"><!-- wp:post-template {"className":"aldakin-cards","layout":{"type":"grid","columnCount":3}} -->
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

<!-- wp:group {"metadata":{"name":"Descargables"},"anchor":"descargables","align":"full","className":"is-style-section-light","layout":{"type":"constrained"}} -->
<div id="descargables" class="wp-block-group alignfull is-style-section-light"><!-- wp:group {"className":"aldakin-titulo","layout":{"type":"default"}} -->
<div class="wp-block-group aldakin-titulo"><!-- wp:heading {"fontSize":"heading-2"} -->
<h2 class="wp-block-heading has-heading-2-font-size">Descarga la guía</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"big"} -->
<p class="has-big-font-size">Síntesis informativa de los cuatro cambios técnicos del REBT 2026 que deben vigilar los equipos de mantenimiento y los Organismos de Control Autorizados.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"aldakin-cards","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}},"layout":{"type":"grid","columnCount":3}} -->
<div class="wp-block-group aldakin-cards" style="margin-top:var(--wp--preset--spacing--60)"><!-- wp:group {"className":"is-style-card-dark","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card-dark"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"fontSize":"heading-4"} -->
<h3 class="wp-block-heading has-heading-4-font-size">REBT 2026: lo que cambia en tu planta (serie de 3 folletos)</h3>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"is-style-framed"} -->
<figure class="wp-block-image size-large is-style-framed"><img src="<?php echo esc_url( content_url( '/uploads/2026/11/noticias__descargables__01-1024x640.png' ) ); ?>" alt="Visual · Portada del folleto descargable"/></figure>
<!-- /wp:image -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline-icon-plus"} -->
<div class="wp-block-button is-style-outline-icon-plus"><a class="wp-block-button__link wp-element-button" href="#">Adecuación de instalaciones ante cambios de normativa</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline-icon-plus"} -->
<div class="wp-block-button is-style-outline-icon-plus"><a class="wp-block-button__link wp-element-button" href="#dossier">Descargar el folleto</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Texto en dos columnas"},"anchor":"cierre","align":"full","className":"is-style-section-light aldakin-lista","layout":{"type":"constrained"}} -->
<div id="cierre" class="wp-block-group alignfull is-style-section-light aldakin-lista"><!-- wp:columns {"className":"aldakin-lista__cols"} -->
<div class="wp-block-columns aldakin-lista__cols"><!-- wp:column {"width":"45%"} -->
<div class="wp-block-column" style="flex-basis:45%"><!-- wp:heading {"fontSize":"heading-2"} -->
<h2 class="wp-block-heading has-heading-2-font-size">¿Hablamos de tu planta?</h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"55%"} -->
<div class="wp-block-column" style="flex-basis:55%"><!-- wp:paragraph {"fontSize":"big"} -->
<p class="has-big-font-size">Si quieres aplicar algo de lo que lees aquí, cuéntanoslo y lo estudiamos contigo.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline-icon-plus"} -->
<div class="wp-block-button is-style-outline-icon-plus"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contacto-alsasua/' ) ); ?>">Cuéntanos qué necesitas</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<?php
/**
 * Title: Cuerpo del artículo (T8)
 * Slug: aldakin/post-cuerpo
 * Categories: aldakin
 * Description: Autor y categoría, imagen destacada enmarcada, índice, contenido y tarjeta para compartir.
 * Keywords: post, artículo
 * Viewport Width: 1440
 * Inserter: no
 *
 * @package smn
 */

?>
<!-- wp:group {"align":"full","className":"is-style-section-white aldakin-post","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-section-white aldakin-post"><!-- wp:separator {"className":"is-style-wide-plus"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide-plus"/>
<!-- /wp:separator -->

<!-- wp:group {"className":"aldakin-post__autor","style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group aldakin-post__autor" style="margin-top:var(--wp--preset--spacing--30)"><!-- wp:avatar {"size":40} /-->

<!-- wp:group {"layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"4px"}}} -->
<div class="wp-block-group"><!-- wp:post-author-name {"fontSize":"small"} /-->

<!-- wp:post-terms {"term":"category","className":"aldakin-tag-solid"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:post-featured-image {"style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} /-->

<!-- wp:columns {"className":"aldakin-post__cols","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns aldakin-post__cols" style="margin-top:var(--wp--preset--spacing--50)"><!-- wp:column {"width":"20%"} -->
<div class="wp-block-column" style="flex-basis:20%"><!-- wp:shortcode -->
[aldakin_toc]
<!-- /wp:shortcode --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"55%"} -->
<div class="wp-block-column" style="flex-basis:55%"><!-- wp:post-content {"className":"aldakin-post__body","layout":{"type":"default"}} /--></div>
<!-- /wp:column -->

<!-- wp:column {"width":"25%"} -->
<div class="wp-block-column" style="flex-basis:25%"><!-- wp:group {"className":"aldakin-share-card","layout":{"type":"default"}} -->
<div class="wp-block-group aldakin-share-card"><!-- wp:group {"layout":{"type":"flex"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-badge-outline"} -->
<p class="is-style-badge-outline">Descargable</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:post-title {"level":2,"fontSize":"small","style":{"typography":{"fontWeight":"400"}}} /-->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline-icon-plus","fontSize":"small"} -->
<div class="wp-block-button is-style-outline-icon-plus"><a class="wp-block-button__link has-small-font-size has-custom-font-size wp-element-button" href="<?php echo esc_url( home_url( '/noticias/#dossier' ) ); ?>">Descargar el folleto</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}},"layout":{"type":"flex"}} -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--30)"><!-- wp:paragraph {"className":"is-style-badge-outline"} -->
<p class="is-style-badge-outline">Compartir</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:shortcode -->
[aldakin_share]
<!-- /wp:shortcode --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

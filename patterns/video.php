<?php
/**
 * Title: Home · Vídeo
 * Slug: aldakin/video
 * Categories: aldakin
 * Description: Titular y vídeo a sangre con nota superpuesta. Sustituye la marca por el bloque de YouTube.
 * Keywords: video, youtube
 * Viewport Width: 1440
 *
 * @package smn
 */

?>
<!-- wp:group {"metadata":{"name":"Vídeo"},"align":"full","className":"is-style-section-white aldakin-video","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-section-white aldakin-video"><!-- wp:group {"className":"aldakin-titulo","layout":{"type":"default"}} -->
<div class="wp-block-group aldakin-titulo"><!-- wp:group {"layout":{"type":"flex"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-badge-outline"} -->
<p class="is-style-badge-outline">Vídeo</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:heading {"fontSize":"heading-2"} -->
<h2 class="wp-block-heading has-heading-2-font-size">Así trabajamos por dentro</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:cover {"url":"<?php echo esc_url( wp_get_attachment_url( 1546 ) ); ?>","id":1546,"dimRatio":30,"overlayColor":"secondary-100","isUserOverlayColor":true,"minHeight":800,"align":"full","className":"aldakin-video__media","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull aldakin-video__media" style="min-height:800px"><img class="wp-block-cover__image-background wp-image-1546" alt="" src="<?php echo esc_url( wp_get_attachment_url( 1546 ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-secondary-100-background-color has-background-dim-30 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"align":"center","className":"aldakin-video__marca has-text-align-center"} -->
<p class="has-text-align-center aldakin-video__marca">[VÍDEO YOUTUBE: «Así trabajamos por dentro» — visita a instalaciones y proyectos en marcha]</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"aldakin-video__nota"} -->
<p class="aldakin-video__nota">Una visita corta a nuestras instalaciones y a proyectos en marcha.</p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:group -->

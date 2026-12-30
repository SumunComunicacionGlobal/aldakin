<?php
/**
 * Title: Proyecto · Vídeo
 * Slug: aldakin/proyecto-video
 * Categories: aldakin
 * Description: Marco de vídeo con botón de reproducir y nota naranja.
 * Keywords: proyecto, video
 * Viewport Width: 1440
 *
 * @package smn
 */

?>
<!-- wp:group {"metadata":{"name":"Vídeo"},"anchor":"video","align":"full","className":"aldakin-seccion","backgroundColor":"tertiary-10","layout":{"type":"constrained"}} -->
<div id="video" class="wp-block-group alignfull aldakin-seccion has-tertiary-10-background-color has-background"><!-- wp:group {"className":"aldakin-titulo","layout":{"type":"default"}} -->
<div class="wp-block-group aldakin-titulo"><!-- wp:paragraph {"className":"is-style-chip"} -->
<p class="is-style-chip">Vídeo</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textColor":"secondary","fontSize":"heading-2"} -->
<h2 class="wp-block-heading has-secondary-color has-text-color has-heading-2-font-size">El proyecto, en marcha</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"aldakin-video-marco aldakin-video-marco--acento","layout":{"type":"default"}} -->
<div class="wp-block-group aldakin-video-marco aldakin-video-marco--acento"><!-- wp:cover {"url":"<?php echo esc_url( wp_get_attachment_url( 1546 ) ); ?>","id":1546,"dimRatio":80,"overlayColor":"secondary-80","isUserOverlayColor":true,"className":"is-style-framed","layout":{"type":"constrained"}} -->
<div class="wp-block-cover is-style-framed"><img class="wp-block-cover__image-background wp-image-1546" alt="" src="<?php echo esc_url( wp_get_attachment_url( 1546 ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-secondary-80-background-color has-background-dim-80 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"align":"center","className":"aldakin-video__marca"} -->
<p class="has-text-align-center aldakin-video__marca">Vídeo · Título del vídeo</p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover -->

<!-- wp:paragraph {"className":"aldakin-video__nota"} -->
<p class="aldakin-video__nota">Comentario breve sobre el vídeo</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

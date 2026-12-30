<?php
/**
 * Title: Vídeo enmarcado con nota
 * Slug: aldakin/video-enmarcado
 * Categories: aldakin
 * Description: Vídeo dentro de un marco con esquinas y una nota verde superpuesta. Sustituye la marca por el bloque de YouTube.
 * Keywords: video, youtube, marco
 * Viewport Width: 1440
 *
 * @package smn
 */

?>
<!-- wp:group {"metadata":{"name":"Vídeo enmarcado"},"align":"full","className":"is-style-section-white","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-section-white"><!-- wp:group {"className":"aldakin-video-marco","layout":{"type":"default"}} -->
<div class="wp-block-group aldakin-video-marco"><!-- wp:cover {"url":"<?php echo esc_url( wp_get_attachment_url( 1546 ) ); ?>","id":1546,"dimRatio":40,"overlayColor":"secondary-100","isUserOverlayColor":true,"className":"is-style-framed","layout":{"type":"constrained"}} -->
<div class="wp-block-cover is-style-framed"><img class="wp-block-cover__image-background wp-image-1546" alt="" src="<?php echo esc_url( wp_get_attachment_url( 1546 ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-secondary-100-background-color has-background-dim-40 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"align":"center","className":"has-text-align-center aldakin-video__marca"} -->
<p class="has-text-align-center aldakin-video__marca">[VÍDEO YOUTUBE: «Vídeo corporativo» — se reproduce dentro de este marco]</p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover -->

<!-- wp:paragraph {"className":"aldakin-video__nota"} -->
<p class="aldakin-video__nota">Comentario breve sobre el vídeo que se reproduce dentro de este marco.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

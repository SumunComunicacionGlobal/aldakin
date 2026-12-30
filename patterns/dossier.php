<?php
/**
 * Title: Dossier descargable
 * Slug: aldakin/dossier
 * Categories: aldakin
 * Description: Sección verde con textura, imagen del dossier enmarcada, texto y botón de descarga.
 * Keywords: dossier, catálogo, descarga
 * Viewport Width: 1440
 *
 * @package smn
 */

?>
<!-- wp:cover {"url":"<?php echo esc_url( wp_get_attachment_url( 406 ) ); ?>","id":406,"dimRatio":20,"overlayColor":"primary","isUserOverlayColor":true,"align":"full","className":"aldakin-dossier","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull aldakin-dossier"><img class="wp-block-cover__image-background wp-image-406" alt="" src="<?php echo esc_url( wp_get_attachment_url( 406 ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-primary-background-color has-background-dim-20 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column {"width":"54%"} -->
<div class="wp-block-column" style="flex-basis:54%"><!-- wp:image {"id":1470,"sizeSlug":"full","className":"aldakin-dossier__media"} -->
<figure class="wp-block-image size-full aldakin-dossier__media"><img class="wp-image-1470" src="<?php echo esc_url( wp_get_attachment_url( 1470 ) ); ?>" alt="Páginas del dossier de ingeniería eléctrica de ALDAKIN"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"layout":{"type":"flex"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-badge-outline"} -->
<p class="is-style-badge-outline">Catálogo de ingeniería eléctrica</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:heading {"fontSize":"heading-2"} -->
<h2 class="wp-block-heading has-heading-2-font-size">Llévate el dossier de Ingeniería Eléctrica.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"big"} -->
<p class="has-big-font-size">Déjanos tu nombre, empresa y correo y descárgalo al momento.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"aldakin-dossier__note"} -->
<p class="aldakin-dossier__note">Dossier de Ingeniería Eléctrica</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline-icon-plus"} -->
<div class="wp-block-button is-style-outline-icon-plus"><a class="wp-block-button__link wp-element-button" href="#dossier">Descargar el dossier</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:separator {"className":"is-style-wide-plus","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}}} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide-plus" style="margin-top:var(--wp--preset--spacing--60)"/>
<!-- /wp:separator --></div></div>
<!-- /wp:cover -->

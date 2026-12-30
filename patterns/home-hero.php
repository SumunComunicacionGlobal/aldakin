<?php
/**
 * Title: Home · Hero
 * Slug: aldakin/home-hero
 * Categories: aldakin
 * Description: Portada: imagen destacada de la página con capa oscura, retícula, etiquetas, titular, entradilla y dos botones.
 * Keywords: home, portada, hero
 * Viewport Width: 1440
 *
 * @package smn
 */

?>
<!-- wp:cover {"useFeaturedImage":true,"dimRatio":60,"overlayColor":"secondary-100","isUserOverlayColor":true,"minHeight":848,"contentPosition":"bottom left","align":"full","className":"aldakin-hero aldakin-hero--dark aldakin-hero--home","layout":{"type":"default"}} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-left aldakin-hero aldakin-hero--dark aldakin-hero--home" style="min-height:848px"><span aria-hidden="true" class="wp-block-cover__background has-secondary-100-background-color has-background-dim-60 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"aldakin-hero__chips","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group aldakin-hero__chips"><!-- wp:paragraph {"className":"is-style-badge-outline"} -->
<p class="is-style-badge-outline">Ingeniería eléctrica</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-badge-outline"} -->
<p class="is-style-badge-outline">Automatización</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-badge-outline"} -->
<p class="is-style-badge-outline">Robótica industrial</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:heading {"level":1,"className":"aldakin-hero__title","fontSize":"display"} -->
<h1 class="wp-block-heading aldakin-hero__title has-display-font-size">Más capacidad.<br>Menos incertidumbre.</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"aldakin-hero__lead","fontSize":"big"} -->
<p class="aldakin-hero__lead has-big-font-size">Somos el socio técnico especializado en ingeniería eléctrica integral y automatización de procesos que ayuda a que la industria funcione mejor.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-icon-arrow"} -->
<div class="wp-block-button is-style-icon-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contacto-alsasua/' ) ); ?>">Hablemos de tu planta</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline-icon-plus"} -->
<div class="wp-block-button is-style-outline-icon-plus"><a class="wp-block-button__link wp-element-button" href="#dossier">Descargar el dossier</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:cover -->

<?php
/**
 * Title: CTA final (diseño footer)
 * Slug: aldakin/cta-final
 * Categories: call-to-action
 * Description: Banda de llamada a la acción sobre secondary-70 con retícula decorativa, tal como aparece encima del footer en el diseño.
 *
 * @package smn
 */

?>
<!-- wp:group {"metadata":{"name":"CTA final"},"align":"full","className":"aldakin-cta","backgroundColor":"secondary-70","textColor":"white","layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-group alignfull aldakin-cta has-white-color has-secondary-70-background-color has-text-color has-background"><!-- wp:group {"layout":{"type":"flex"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-badge-outline"} -->
<p class="is-style-badge-outline"><?php esc_html_e( 'Contacta con nosotros', 'smn' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:heading {"fontSize":"display"} -->
<h2 class="wp-block-heading has-display-font-size"><?php esc_html_e( 'Cuéntanos tu reto técnico.', 'smn' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"aldakin-cta__lead","textColor":"neutral-30","fontSize":"big"} -->
<p class="aldakin-cta__lead has-neutral-30-color has-text-color has-big-font-size"><?php esc_html_e( 'Hablamos de tu planta, de lo que necesitas conseguir y de cómo llegar con el menor riesgo. El presupuesto llegará después, con una base sólida.', 'smn' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-icon-arrow"} -->
<div class="wp-block-button is-style-icon-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contacto-alsasua/' ) ); ?>"><?php esc_html_e( 'Cuéntanos tu proyecto', 'smn' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline-icon-plus"} -->
<div class="wp-block-button is-style-outline-icon-plus"><a class="wp-block-button__link wp-element-button" href="tel:+34669929410"><?php esc_html_e( 'Llamar al 669 929 410', 'smn' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

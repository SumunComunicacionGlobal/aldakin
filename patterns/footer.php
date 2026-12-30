<?php
/**
 * Title: Footer
 * Slug: aldakin/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Inserter: no
 *
 * @package smn
 */

$smn_link = static function ( $id, $label ) {
	$url = get_permalink( $id );
	return sprintf( '<a href="%s">%s</a>', esc_url( $url ? $url : '#' ), esc_html( $label ) );
};
$smn_col = static function ( $title, $items ) {
	$html  = '<!-- wp:group {"className":"site-footer__col","layout":{"type":"flex","orientation":"vertical"}} -->' . "\n";
	$html .= '<div class="wp-block-group site-footer__col"><!-- wp:paragraph {"className":"site-footer__title","fontSize":"caption"} -->' . "\n";
	$html .= '<p class="site-footer__title has-caption-font-size">' . esc_html( $title ) . '</p>' . "\n" . '<!-- /wp:paragraph -->';
	foreach ( $items as $item ) {
		$html .= "\n\n" . '<!-- wp:paragraph -->' . "\n" . '<p>' . $item . '</p>' . "\n" . '<!-- /wp:paragraph -->';
	}
	return $html . '</div>' . "\n" . '<!-- /wp:group -->';
};
?>
<!-- wp:cover {"url":"<?php echo esc_url( wp_get_attachment_url( 406 ) ); ?>","id":406,"dimRatio":0,"isUserOverlayColor":true,"align":"full","className":"site-footer__main","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull site-footer__main"><img class="wp-block-cover__image-background wp-image-406" alt="" src="<?php echo esc_url( wp_get_attachment_url( 406 ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"site-footer__columns","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group site-footer__columns"><!-- wp:group {"className":"site-footer__brand","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group site-footer__brand"><!-- wp:image {"width":"243px","sizeSlug":"full","linkDestination":"custom"} -->
<figure class="wp-block-image size-full is-resized"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/logo-aldakin-white.svg' ) ); ?>" alt="ALDAKIN" style="width:243px"/></a></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'Ingeniería eléctrica, automatización y robótica industrial.', 'smn' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"site-footer__nav","layout":{"type":"grid","columnCount":4,"minimumColumnWidth":null}} -->
<div class="wp-block-group site-footer__nav"><?php
echo $smn_col( __( 'Servicios', 'smn' ), array( $smn_link( 237, 'Ingeniería Eléctrica' ), $smn_link( 238, 'Automatización y Robótica' ), $smn_link( 239, 'Mantenimiento Industrial' ), $smn_link( 240, 'Cuadros Eléctricos' ) ) ) . "\n\n"; // phpcs:ignore WordPress.Security.EscapeOutput
echo $smn_col( __( 'Empresa', 'smn' ), array( $smn_link( 227, 'Proyectos' ), $smn_link( 228, 'Innovación' ), $smn_link( 229, 'Quiénes somos' ), $smn_link( 230, 'Credenciales' ), $smn_link( 231, 'Recursos' ) ) ) . "\n\n"; // phpcs:ignore WordPress.Security.EscapeOutput
echo $smn_col( __( 'Sedes', 'smn' ), array( $smn_link( 232, 'Alsasua (central)' ), $smn_link( 233, 'Vitoria' ), $smn_link( 234, 'Andoain' ), $smn_link( 235, 'Pamplona' ) ) ) . "\n\n"; // phpcs:ignore WordPress.Security.EscapeOutput
echo $smn_col( __( 'Contacto', 'smn' ), array( '<a href="tel:+34669929410">669 929 410</a>', '<a href="mailto:liglesias@aldakin.com">liglesias@aldakin.com</a>', '<a href="https://www.aldakin.com">www.aldakin.com</a>' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"site-footer__legal","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group site-footer__legal"><!-- wp:paragraph {"fontSize":"caption"} -->
<p class="has-caption-font-size">© <?php echo esc_html( gmdate( 'Y' ) ); ?> ALDAKIN</p>
<!-- /wp:paragraph -->

<!-- wp:navigation {"ref":317,"overlayMenu":"never","className":"site-footer__legal-menu","fontSize":"caption"} /--></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

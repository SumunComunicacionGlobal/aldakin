<?php
/**
 * Title: Header oscuro
 * Slug: aldakin/header-dark
 * Categories: header
 * Block Types: core/template-part/header
 * Inserter: no
 *
 * @package smn
 */

?>
<!-- wp:group {"metadata":{"name":"Header oscuro"},"align":"full","className":"site-header__bar site-header--dark","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignfull site-header__bar site-header--dark"><!-- wp:image {"width":"152px","sizeSlug":"full","linkDestination":"custom","className":"site-header__logo"} -->
<figure class="wp-block-image size-full is-resized site-header__logo"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/logo-aldakin-white.svg' ) ); ?>" alt="ALDAKIN" style="width:152px"/></a></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"site-header__nav","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
<div class="wp-block-group site-header__nav"><!-- wp:navigation {"ref":318,"overlayMenu":"mobile","className":"site-header__menu","layout":{"type":"flex","justifyContent":"right"}} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

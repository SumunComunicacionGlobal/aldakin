<?php
/**
 * Title: Página · Institucional (T5)
 * Slug: aldakin/pagina-institucional
 * Categories: aldakin
 * Description: Quiénes somos: hero, qué es, trayectoria, vídeo, responsabilidad, valores, cómo trabajamos, dónde estamos y CTA.
 * Keywords: pagina, plantilla
 * Viewport Width: 1440
 * Block Types: core/post-content
 * Post Types: page
 *
 * @package smn
 */

?>
<?php
// Hero sincronizado «Hero» (bloque reutilizable); si no existiera, no se inserta nada.
$smn_hero = get_page_by_path( 'hero', OBJECT, 'wp_block' );
if ( $smn_hero ) :
	?>
<!-- wp:block {"ref":<?php echo (int) $smn_hero->ID; ?>} /-->
<?php endif; ?>

<!-- wp:pattern {"slug":"aldakin/que-es"} /-->

<!-- wp:pattern {"slug":"aldakin/trayectoria"} /-->

<!-- wp:pattern {"slug":"aldakin/video-enmarcado"} /-->

<!-- wp:pattern {"slug":"aldakin/responsabilidad"} /-->

<!-- wp:pattern {"slug":"aldakin/valores"} /-->

<!-- wp:pattern {"slug":"aldakin/como-trabajamos"} /-->

<!-- wp:pattern {"slug":"aldakin/donde-estamos"} /-->

<!-- wp:block {"ref":267,"content":{"Eyebrow":{"content":"Contacta con nosotros"},"Titular":{"content":"Cuéntanos tu reto técnico."},"Texto":{"content":"Hablamos de tu planta, de lo que necesitas conseguir y de cómo llegar con el menor riesgo. El presupuesto llegará después, con una base sólida."},"Botón 1":{"text":"Cuéntanos tu proyecto","url":"/contacto-alsasua/"},"Botón 2":{"text":"Llamar al 669 929 410","url":"tel:+34669929410"}}} /-->

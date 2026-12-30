<?php
/**
 * Title: Página · Ficha de servicio (T3)
 * Slug: aldakin/pagina-servicio
 * Categories: aldakin
 * Description: Ficha de servicio completa: hero, qué incluye, filas alternas, cobertura y 24 h, proceso, casos, preguntas, servicios y recursos relacionados, contacto y CTA.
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

<!-- wp:pattern {"slug":"aldakin/lista-dos-columnas"} /-->

<!-- wp:pattern {"slug":"aldakin/filas-alternas"} /-->

<!-- wp:block {"ref":901} /-->

<!-- wp:pattern {"slug":"aldakin/proceso"} /-->

<!-- wp:pattern {"slug":"aldakin/casos"} /-->

<!-- wp:pattern {"slug":"aldakin/faq"} /-->

<!-- wp:pattern {"slug":"aldakin/servicios-relacionados"} /-->

<!-- wp:pattern {"slug":"aldakin/articulos-relacionados"} /-->

<!-- wp:block {"ref":268} /-->

<!-- wp:block {"ref":267,"content":{"Eyebrow":{"content":"Contacta con nosotros"},"Titular":{"content":"Cuéntanos tu reto técnico."},"Texto":{"content":"Hablamos de tu planta, de lo que necesitas conseguir y de cómo llegar con el menor riesgo. El presupuesto llegará después, con una base sólida."},"Botón 1":{"text":"Cuéntanos tu proyecto","url":"/contacto-alsasua/"},"Botón 2":{"text":"Llamar al 669 929 410","url":"tel:+34669929410"}}} /-->

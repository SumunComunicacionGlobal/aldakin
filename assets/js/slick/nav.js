/*!
 * Navegación común de los carruseles slick del theme (Figma casos de éxito):
 * flechas redondas sobre una línea con cruces y, si hay puntos, encima de las flechas.
 * Uso: aldakinSlick($el, opcionesSlick). Las opciones de data-slick del bloque se respetan.
 */
window.aldakinSlick = function ($el, options) {
  var $ = window.jQuery;
  var arrow = function (dir, label) {
    return '<button type="button" class="aldakin-slick__arrow aldakin-slick__arrow--' + dir + '" aria-label="' + label + '"></button>';
  };

  var $nav = $('<div class="aldakin-slick__nav"><div class="aldakin-slick__arrows"></div></div>');
  var $arrows = $nav.children('.aldakin-slick__arrows');
  $el.after($nav);

  // Flechas solo si están activadas y hay más tarjetas que huecos; puntos solo si están activados.
  var update = function (s) {
    var showArrows = s.options.arrows && s.slideCount > s.options.slidesToShow;
    var $dots = $nav.children('.slick-dots');
    $nav.prepend($dots); // slick añade los puntos al final: van encima de las flechas.
    $arrows.prop('hidden', !showArrows);
    $nav.prop('hidden', !showArrows && !(s.options.dots && $dots.length));
  };
  $el.on('init reInit breakpoint setPosition', function (e, s) {
    update(s);
  });

  $el.slick($.extend({
    appendArrows: $arrows,
    appendDots: $nav,
    prevArrow: arrow('prev', 'Anterior'),
    nextArrow: arrow('next', 'Siguiente')
  }, options || {}));
};

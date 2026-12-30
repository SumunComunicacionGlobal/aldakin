/*!
 * Plantillas de entrada con estilo «Carrusel» (.is-style-carousel) → carrusel slick.
 * 3 tarjetas; 2 por debajo de $below-tablet (≤991px); 1 por debajo de $below-mobile (≤781px).
 */
(function ($) {
  $('.aldakin-slick').each(function () {
    var $grid = $(this);
    if ($grid.children('li').length < 2) {
      return;
    }
    window.aldakinSlick($grid, {
      rows: 0,
      slidesToShow: 3,
      slidesToScroll: 1,
      infinite: false,
      speed: 400,
      edgeFriction: 0.15,
      dots: $grid.hasClass('has-dots'),
      responsive: [
        { breakpoint: 992, settings: { slidesToShow: 2 } },
        { breakpoint: 782, settings: { slidesToShow: 1 } }
      ]
    });
  });
})(jQuery);

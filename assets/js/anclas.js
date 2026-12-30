/**
 * Barra de anclas sticky (.aldakin-anclas-sec):
 * - Scroll horizontal también con la rueda vertical, y degradado en el borde por el que queda contenido.
 * - Resalta el botón de la sección visible y lo desplaza a la vista dentro de la barra.
 * - Los enlaces #ancla de la página bajan dejando libre la cabecera fija más la barra.
 */
(function () {
	var bar = document.querySelector('.aldakin-anclas-sec');
	if (!bar) return;
	var row = bar.querySelector(':scope > .wp-block-buttons');

	function offset() {
		var header = document.querySelector('.site-header');
		var h = header ? header.getBoundingClientRect().height : 88;
		var adminbar = document.getElementById('wpadminbar');
		if (adminbar && getComputedStyle(adminbar).position === 'fixed') h += adminbar.offsetHeight;
		return h + bar.offsetHeight + 16;
	}
	window.aldakinAnclasOffset = offset;

	// Enlaces a anclas: sustituye al desplazamiento fijo de 120 px de smn.js en esta página.
	document.addEventListener('click', function (e) {
		var a = e.target.closest && e.target.closest('a[href^="#"]');
		if (!a) return;
		var id = a.getAttribute('href').slice(1);
		var t = id && document.getElementById(id);
		if (!t) return;
		e.preventDefault();
		e.stopPropagation();
		window.scrollTo({ top: t.getBoundingClientRect().top + window.pageYOffset - offset(), behavior: 'smooth' });
		history.replaceState(null, '', '#' + id);
	}, true);

	if (!row) return;

	function edges() {
		var pad = getComputedStyle(row).paddingLeft;
		if (row.style.scrollPaddingInline !== pad) row.style.scrollPaddingInline = pad;
		var max = row.scrollWidth - row.clientWidth;
		row.classList.toggle('has-more-left', row.scrollLeft > 2);
		row.classList.toggle('has-more-right', row.scrollLeft < max - 2);
	}
	row.addEventListener('scroll', edges, { passive: true });
	window.addEventListener('resize', edges);
	edges();

	// Rueda vertical → scroll horizontal mientras quede recorrido en esa dirección.
	row.addEventListener('wheel', function (e) {
		if (Math.abs(e.deltaY) <= Math.abs(e.deltaX)) return;
		var max = row.scrollWidth - row.clientWidth;
		if (max <= 0) return;
		if ((e.deltaY < 0 && row.scrollLeft <= 0) || (e.deltaY > 0 && row.scrollLeft >= max)) return;
		e.preventDefault();
		row.scrollLeft += e.deltaY;
	}, { passive: false });

	// Sección visible.
	var items = [].slice.call(row.querySelectorAll('.wp-block-button')).map(function (b) {
		var a = b.querySelector('a[href^="#"]');
		var t = a && document.getElementById(a.getAttribute('href').slice(1));
		return t ? { btn: b, target: t } : null;
	}).filter(Boolean);
	var current = null;
	function spy() {
		var line = offset() + 8, active = null;
		items.forEach(function (it) {
			var r = it.target.getBoundingClientRect();
			if (r.top <= line && r.bottom > line) active = it;
		});
		if (active === current) return;
		if (current) current.btn.classList.remove('is-active');
		current = active;
		if (!active) return;
		active.btn.classList.add('is-active');
		var left = active.btn.offsetLeft - (row.clientWidth - active.btn.offsetWidth) / 2;
		row.scrollTo({ left: left, behavior: 'smooth' });
	}
	var ticking = false;
	window.addEventListener('scroll', function () {
		if (ticking) return;
		ticking = true;
		requestAnimationFrame(function () { ticking = false; spy(); });
	}, { passive: true });
	spy();
})();

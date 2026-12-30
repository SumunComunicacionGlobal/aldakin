/**
 * Sumun Copydoc · front
 * 1. Filtro de proyectos por sector y línea de servicio (sin URLs nuevas).
 * 2. Oculta en «Otras sedes» el enlace a la sede actual.
 */
(function () {
	'use strict';

	// 1. Filtro: los botones llevan data-term="sector-automocion" y cada
	// tarjeta del Query Loop tiene las mismas clases (post_class).
	document.querySelectorAll('.sumun-filter').forEach(function (filter) {
		var target = document.querySelector(filter.dataset.target || '');
		if (!target) return;
		var active = {};
		var items = target.querySelectorAll('.wp-block-post');
		var empty = document.createElement('p');
		empty.className = 'sumun-filter__empty';
		empty.textContent = 'No hay proyectos con ese filtro.';
		empty.hidden = true;
		target.appendChild(empty);

		function apply() {
			var shown = 0;
			items.forEach(function (li) {
				var ok = Object.keys(active).every(function (tax) {
					return !active[tax] || li.classList.contains(active[tax]);
				});
				li.hidden = !ok;
				if (ok) shown++;
			});
			empty.hidden = shown > 0;
		}

		filter.addEventListener('click', function (e) {
			var btn = e.target.closest('button[data-term]');
			if (!btn) return;
			var group = btn.closest('.sumun-filter__group');
			group.querySelectorAll('button').forEach(function (b) {
				b.classList.toggle('is-active', b === btn);
				b.setAttribute('aria-pressed', b === btn ? 'true' : 'false');
			});
			active[group.dataset.tax] = btn.dataset.term;
			apply();
		});
	});

	// 2. Otras sedes: quitar la sede en la que estamos.
	var here = location.pathname.replace(/\/?$/, '/');
	document.querySelectorAll('.sumun-hide-current a').forEach(function (a) {
		var path = new URL(a.href, location.href).pathname.replace(/\/?$/, '/');
		if (path === here) {
			var li = a.closest('li');
			if (li) li.remove();
		}
	});
})();

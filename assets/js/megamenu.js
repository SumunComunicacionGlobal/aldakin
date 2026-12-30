/**
 * Megamenús (inc/smn_megamenu.php):
 * - El texto del ítem, si no lleva a ninguna página («#»), abre y cierra el panel como el botón.
 * - Al pulsar un enlace del panel, el panel se cierra (también si el ratón sigue encima).
 * - En la superposición del menú móvil, un enlace a una sección de la página (#contacto) cierra la superposición.
 */
(function () {
	document.addEventListener('click', function (e) {
		var t = e.target;
		if (!t.closest) return;

		// Texto del ítem sin página: hace de botón.
		var label = t.closest('li.has-megamenu > a.wp-block-navigation-item__content');
		if (label && label.getAttribute('href') === '#') {
			var btn = label.parentNode.querySelector(':scope > .wp-block-navigation-submenu__toggle');
			if (btn) {
				e.preventDefault();
				btn.click();
			}
			return;
		}

		var link = t.closest('.aldakin-mega__panel a[href]');
		if (!link) return;
		var item = link.closest('li.has-megamenu');
		var overlay = link.closest('.wp-block-navigation__responsive-container.is-menu-open');

		if (overlay) {
			var href = link.getAttribute('href');
			var url = new URL(href, location.href);
			if (url.hash && url.pathname === location.pathname) {
				var close = overlay.querySelector('.wp-block-navigation__responsive-container-close, .wp-block-navigation-overlay-close, [aria-label="Cerrar menú"], [aria-label="Close menu"]');
				if (close) close.click();
			}
			return;
		}

		// Escritorio: cierra el panel hasta que el ratón salga del ítem.
		if (item) {
			var toggle = item.querySelector(':scope > .wp-block-navigation-submenu__toggle');
			if (toggle && toggle.getAttribute('aria-expanded') === 'true') toggle.click();
			item.classList.add('is-mega-closed');
			if (document.activeElement) document.activeElement.blur();
			item.addEventListener('mouseleave', function off() {
				item.classList.remove('is-mega-closed');
				item.removeEventListener('mouseleave', off);
			});
		}
	});
})();

/**
 * Mientras un megamenú de escritorio está abierto (ratón, teclado o clic), el <body> lleva
 * «scrolled» (cabecera con fondo) y «megamenu-open». Al cerrarse el último, «scrolled» queda
 * según el desplazamiento de ese momento, como lo pone smn.js (scrollY > 10).
 * No afecta a la superposición del menú móvil.
 */
(function () {
	var body = document.body;
	var sel = '.site-header__menu .wp-block-navigation__responsive-container:not(.is-menu-open) li.has-megamenu > .aldakin-mega__container';
	var pending = false;

	function anyOpen() {
		var list = document.querySelectorAll(sel);
		for (var i = 0; i < list.length; i++) {
			if (getComputedStyle(list[i]).visibility === 'visible') return true;
		}
		return false;
	}

	function sync() {
		pending = false;
		if (anyOpen()) {
			body.classList.add('megamenu-open', 'scrolled');
		} else if (body.classList.contains('megamenu-open')) {
			body.classList.remove('megamenu-open');
			body.classList.toggle('scrolled', window.scrollY > 10);
		}
	}

	function schedule() {
		if (pending) return;
		pending = true;
		requestAnimationFrame(sync);
	}

	['mouseover', 'mouseout', 'focusin', 'focusout', 'click', 'keyup'].forEach(function (type) {
		document.addEventListener(type, schedule, true);
	});

	// smn.js quita «scrolled» al volver arriba: con un megamenú abierto, se mantiene.
	window.addEventListener('scroll', function () {
		if (body.classList.contains('megamenu-open')) body.classList.add('scrolled');
	}, { passive: true });

	// Apertura y cierre por el botón (aria-expanded), también cuando lo cambia core (Escape, clic fuera).
	if (window.MutationObserver) {
		var mo = new MutationObserver(schedule);
		document.querySelectorAll('li.has-megamenu > .wp-block-navigation-submenu__toggle').forEach(function (b) {
			mo.observe(b, { attributes: true, attributeFilter: ['aria-expanded'] });
		});
		document.querySelectorAll('li.has-megamenu').forEach(function (li) {
			mo.observe(li, { attributes: true, attributeFilter: ['class'] });
		});
	}
})();

/**
 * Color de cada división: el filete superior de cada columna (borde del bloque en el patrón)
 * se copia a --division, que la superposición móvil usa para la barra vertical.
 */
document.querySelectorAll('.aldakin-mega__col').forEach(function (col) {
	if (col.style.borderTopColor) col.style.setProperty('--division', col.style.borderTopColor);
});

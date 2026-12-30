/**
 * Enlaces «?servicio=<valor>#contacto»: al pulsarlos se selecciona ese valor
 * en el select your-service del formulario de #contacto y se baja hasta él.
 * Si la página se abre con ?servicio= en la URL, también lo preselecciona.
 */
(function () {
	function norm(s) {
		return (s || '').normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim()
			.replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
	}
	function pick(val) {
		var sel = document.querySelector('#contacto select[name="your-service"]') || document.querySelector('select[name="your-service"]');
		if (!sel || !val) return;
		var k = norm(val);
		for (var i = 0; i < sel.options.length; i++) {
			if (norm(sel.options[i].value) === k) {
				sel.selectedIndex = i;
				sel.dispatchEvent(new Event('change', { bubbles: true }));
				return;
			}
		}
	}
	document.addEventListener('click', function (e) {
		var a = e.target.closest && e.target.closest('a[href*="servicio="]');
		if (!a) return;
		var u = new URL(a.href, location.href);
		if (u.origin + u.pathname !== location.origin + location.pathname) return;
		var hash = u.hash || '#contacto';
		var t = document.getElementById(hash.slice(1));
		if (!t) return;
		e.preventDefault();
		pick(u.searchParams.get('servicio'));
		// Mismo desfase que las anclas: 120 px (smn.js) o cabecera + barra de anclas (anclas.js).
		var off = window.aldakinAnclasOffset ? window.aldakinAnclasOffset() : 120;
		window.scrollTo({ top: t.getBoundingClientRect().top + window.pageYOffset - off, behavior: 'smooth' });
		history.replaceState(null, '', hash);
	});
	pick(new URLSearchParams(location.search).get('servicio'));
})();

/**
 * Divisiones de la home (Figma 5139-32818).
 * Escritorio: fija el bloque y el scroll recorre las filas (abajo avanza, arriba
 * retrocede, con snap a cada fila). Clic o Intro/Espacio en una fila lleva el
 * scroll a su posición. Sin JS, en móvil o con movimiento reducido no se fija y
 * todas las filas se ven activas.
 */
(function () {
	if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') return;
	gsap.registerPlugin(ScrollTrigger);

	function headerOffset() {
		var h = document.querySelector('.site-header');
		return h ? h.getBoundingClientRect().height : 0;
	}

	function init(cols) {
		var items = Array.prototype.slice.call(cols.querySelectorAll('.aldakin-div__item'));
		var slides = Array.prototype.slice.call(cols.querySelectorAll('.aldakin-div__slide'));
		var n = Math.min(items.length, slides.length);
		if (n < 2) return;
		items = items.slice(0, n);
		slides = slides.slice(0, n);

		var mm = gsap.matchMedia();
		mm.add('(min-width: 782px) and (prefers-reduced-motion: no-preference)', function () {
			var current = -1;
			var st;

			function setActive(i) {
				if (i === current) return;
				current = i;
				items.forEach(function (el, k) {
					el.classList.toggle('is-active', k === i);
					el.setAttribute('aria-current', k === i ? 'true' : 'false');
				});
				slides.forEach(function (el, k) {
					el.classList.toggle('is-active', k === i);
					el.inert = k !== i;
					el.setAttribute('aria-hidden', k === i ? 'false' : 'true');
				});
			}

			function goTo(i) {
				var top = st.start + (st.end - st.start) * i / (n - 1);
				window.scrollTo({ top: Math.round(top) + 1, behavior: 'smooth' });
			}

			cols.classList.add('is-interactive');
			items.forEach(function (el, k) {
				var title = el.querySelector('h3');
				el.setAttribute('role', 'button');
				el.setAttribute('tabindex', '0');
				if (title) el.setAttribute('aria-label', title.textContent.trim());
				el._divClick = function () { goTo(k); };
				el._divKey = function (e) {
					if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); goTo(k); }
				};
				el.addEventListener('click', el._divClick);
				el.addEventListener('keydown', el._divKey);
			});
			setActive(0);

			st = ScrollTrigger.create({
				trigger: cols,
				pin: true,
				start: function () {
					var head = headerOffset();
					var free = window.innerHeight - head - cols.offsetHeight;
					return 'top ' + Math.round(head + Math.max(24, free / 2)) + 'px';
				},
				end: function () { return '+=' + Math.round((n - 1) * window.innerHeight * 0.7); },
				invalidateOnRefresh: true,
				snap: {
					snapTo: 1 / (n - 1),
					duration: { min: 0.2, max: 0.5 },
					delay: 0.08,
					ease: 'power1.inOut'
				},
				onUpdate: function (self) {
					setActive(Math.round(self.progress * (n - 1)));
				}
			});

			return function () {
				cols.classList.remove('is-interactive');
				items.forEach(function (el) {
					el.classList.remove('is-active');
					['role', 'tabindex', 'aria-label', 'aria-current'].forEach(function (a) { el.removeAttribute(a); });
					el.removeEventListener('click', el._divClick);
					el.removeEventListener('keydown', el._divKey);
				});
				slides.forEach(function (el) {
					el.classList.remove('is-active');
					el.inert = false;
					el.removeAttribute('aria-hidden');
				});
			};
		});
	}

	function start() {
		document.querySelectorAll('.aldakin-div__cols').forEach(init);
		// Las fotos y fuentes pueden cambiar alturas: recalcula al terminar de cargar.
		window.addEventListener('load', function () { ScrollTrigger.refresh(); });
	}

	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start);
	else start();
})();

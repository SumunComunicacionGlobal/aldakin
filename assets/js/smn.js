// Añade clase a body cuando se hace scroll (cabecera fija con fondo).
(function () {
    function smnScrolled() {
        document.body.classList.toggle("scrolled", window.scrollY > 10);
    }
    window.addEventListener("scroll", smnScrolled, { passive: true });
    document.addEventListener("DOMContentLoaded", smnScrolled);
    window.addEventListener("load", smnScrolled);
})();

(function () {
    function smnAvatarFallback(image) {
        if (!image.matches("img[data-avatar-fallback]")) return;
        const fallback = image.dataset.avatarFallback;
        delete image.dataset.avatarFallback;
        image.removeAttribute("srcset");
        image.src = fallback;
    }

    document.addEventListener("error", function (event) {
        if (event.target instanceof HTMLImageElement) smnAvatarFallback(event.target);
    }, true);

    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll("img[data-avatar-fallback]").forEach((image) => {
            if (image.complete && image.naturalWidth === 0) smnAvatarFallback(image);
        });
    });
})();

document.addEventListener("DOMContentLoaded", function () {
    if (!window.CSS || !CSS.registerProperty ||
        !CSS.supports("animation-timeline: view()") ||
        !CSS.supports("animation-range: entry 100% cover 80%") ||
        !CSS.supports("background-clip: text") ||
        !CSS.supports("-webkit-text-fill-color: transparent")) return;

    document.querySelectorAll("p.scroll--reveal-text").forEach((paragraph) => {
        const content = document.createElement("span");
        content.className = "reveal-text-content";
        while (paragraph.firstChild) content.appendChild(paragraph.firstChild);
        paragraph.appendChild(content);
        paragraph.classList.add("is-reveal-ready");
    });
});

// Añade botones de scroll a la izquierda y derecha
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll(".is-style-group-horizontal-scroll-btns").forEach((content) => {
        if (content.children.length > 1) {
            const rightBtn = document.createElement("button");
            rightBtn.classList.add("scrolling-button", "scrolling-button--right");
            rightBtn.innerHTML = "→";
            rightBtn.disabled = false;

            const leftBtn = document.createElement("button");
            leftBtn.classList.add("scrolling-button", "scrolling-button--left");
            leftBtn.innerHTML = "←";
            leftBtn.disabled = true;

            const buttonContainer = document.createElement("div");
            buttonContainer.classList.add("scrolling-button-container");
            buttonContainer.appendChild(leftBtn);
            buttonContainer.appendChild(rightBtn);
            //content.parentNode.insertBefore(buttonContainer, content.nextSibling);
            // Agregar el contenedor de botones antes del contenido
            content.parentNode.insertBefore(buttonContainer, content);

            // Desplazamiento fijo para móvil y desktop
            function getScrollStep() {
                return window.innerWidth < 768 ? 400 : 288;
            }

            rightBtn.addEventListener("click", () => {
                const scrollContent = content;
                const scrollStep = getScrollStep();
                scrollContent.scrollLeft += scrollStep;
                leftBtn.disabled = false;

                if (scrollContent.scrollWidth - scrollContent.scrollLeft - scrollContent.clientWidth <= 0) {
                    rightBtn.disabled = true;
                }
            });

            leftBtn.addEventListener("click", () => {
                const scrollContent = content;
                const scrollStep = getScrollStep();
                scrollContent.scrollLeft -= scrollStep;
                rightBtn.disabled = false;

                if (scrollContent.scrollLeft <= 0) {
                    leftBtn.disabled = true;
                }
            });
        }
    });
});

// Añade drag para los elementos con scroll horizontal
document.addEventListener('DOMContentLoaded', (event) => {
    const sliders = document.querySelectorAll('.is-style-group-horizontal-scroll');
    let isDown = false;
    let startX;
    let scrollLeft;
  
    // Añade el evento a cada slider
    sliders.forEach(slider => {
        slider.addEventListener('mousedown', (e) => {
            isDown = true;
            slider.classList.add('active');
            startX = e.pageX - slider.offsetLeft;
            scrollLeft = slider.scrollLeft;
        });
        slider.addEventListener('mouseleave', () => {
            isDown = false;
            slider.classList.remove('active');
        });
        slider.addEventListener('mouseup', () => {
            isDown = false;
            slider.classList.remove('active');
        });
        slider.addEventListener('mousemove', (e) => {
            if(!isDown) return;
            e.preventDefault();
            const x = e.pageX - slider.offsetLeft;
            const walk = (x - startX) * 3; //scroll-fast
            slider.scrollLeft = scrollLeft - walk;
            console.log(walk);
        });
    });
  
  });

// Navegación suave para enlaces a anclas
// Navegación suave para enlaces a anclas con offset para barra fija
document.addEventListener('DOMContentLoaded', (event) => {
    const anchorLinks = document.querySelectorAll('a[href^="#"]');
    const offset = 120; // px
    anchorLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            const href = link.getAttribute('href');
            // Ignora enlaces vacíos o solo "#"
            if (!href || href === '#') return;
            e.preventDefault();
            const targetId = href.substring(1);
            const targetElement = document.getElementById(targetId);
            if (targetElement) {
                const elementPosition = targetElement.getBoundingClientRect().top + window.pageYOffset;
                const offsetPosition = elementPosition - offset;
                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });
});


// Reproducir automáticamente los vídeos con atributo muted al hacer scroll
document.addEventListener('DOMContentLoaded', (event) => {
    const videos = document.querySelectorAll('video[muted]');
    const observerOptions = {
        root: null,
        rootMargin: '0px',
        threshold: 0.5
    };

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.play();
            } else {
                entry.target.pause();
            }
        });
    }, observerOptions);

    videos.forEach(video => {
        observer.observe(video);
    });
});

// Abre los links externos y los PDF en pestaña nueva
document.addEventListener('DOMContentLoaded', (event) => {
    const links = document.querySelectorAll('a[href]');
    links.forEach(link => {
        const url = new URL(link.href, window.location.href);
        const isPdf = url.pathname.toLowerCase().endsWith('.pdf');
        const isExternal = /^https?:$/.test(url.protocol) && url.hostname !== window.location.hostname;
        if (isPdf || isExternal) {
            link.setAttribute('target', '_blank');
            link.setAttribute('rel', 'noopener noreferrer');
        }
    });
});

// Mostrar .contenido-pagina-wrapper al marcar el checkbox de aceptación de Contact Form 7
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.wpcf7-acceptance input').forEach(function(checkbox) {
        checkbox.addEventListener('change', function() {
            if (checkbox.checked) {
                const wpcf7Parent = checkbox.closest('.wpcf7');
                if (wpcf7Parent) {
                    const contenidoWrapper = wpcf7Parent.querySelector('.contenido-pagina-wrapper');
                    if (contenidoWrapper) {
                        contenidoWrapper.style.display = 'block';
                    }
                }
            }
            // No hacer nada al desactivar el checkbox
        });
    });
});
/**
 * Marquee de los grupos .infinite-scroll: los elementos se escriben una vez en
 * el editor; aquí se agrupan en una tanda y se clona las veces necesarias para
 * cubrir el ancho (las copias, ocultas a lectores de pantalla). La animación es
 * la de _marquee.scss, con la duración ajustada al ancho para que la velocidad
 * sea siempre la misma. Con movimiento reducido no se clona ni se anima.
 */
(function () {
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)');

    function build(group) {
        var set = group.querySelector(':scope > .infinite-scroll__set');
        if (!set) {
            set = document.createElement('div');
            set.className = 'infinite-scroll__set';
            while (group.firstChild) set.appendChild(group.firstChild);
            group.appendChild(set);
        }
        group.querySelectorAll(':scope > .infinite-scroll__clone').forEach(function (c) { c.remove(); });

        if (reduce.matches) {
            group.classList.remove('is-marquee-ready');
            return;
        }

        // El hueco entre tandas tiene que ser el mismo que entre elementos.
        group.style.removeProperty('--marquee-gap');
        var gap = parseFloat(getComputedStyle(group).columnGap) || 0;
        group.style.setProperty('--marquee-gap', gap + 'px');
        group.classList.add('is-marquee-ready');

        var setW = set.getBoundingClientRect().width;
        if (!setW) return;
        var copies = Math.ceil(group.clientWidth / (setW + gap)) + 1;
        for (var i = 0; i < copies; i++) {
            var clone = set.cloneNode(true);
            clone.classList.add('infinite-scroll__clone');
            clone.setAttribute('aria-hidden', 'true');
            clone.inert = true;
            group.appendChild(clone);
        }
        var speed = parseFloat(getComputedStyle(group).getPropertyValue('--marquee-speed')) || 40;
        group.style.setProperty('--marquee-duration', ((setW + gap) / speed).toFixed(2) + 's');
    }

    function buildAll() {
        document.querySelectorAll('.infinite-scroll').forEach(build);
    }

    function init() {
        if (!document.querySelector('.infinite-scroll')) return;
        buildAll();
        if (document.fonts && document.fonts.ready) document.fonts.ready.then(buildAll);
        var lastW = window.innerWidth, t;
        window.addEventListener('resize', function () {
            if (window.innerWidth === lastW) return;
            lastW = window.innerWidth;
            clearTimeout(t);
            t = setTimeout(buildAll, 200);
        });
        if (reduce.addEventListener) reduce.addEventListener('change', buildAll);
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
    else init();
})();

/* INCUSEG — interacciones del sitio (sin dependencias) */
(() => {
    'use strict';

    const header = document.querySelector('.site-header');
    const menu = document.getElementById('menu');
    const toggle = document.querySelector('.menu-toggle');

    // Header más sólido al hacer scroll
    const onScroll = () => header?.classList.toggle('is-scrolled', window.scrollY > 30);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    // Menú móvil
    toggle?.addEventListener('click', () => {
        const open = menu.classList.toggle('is-open');
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? 'Cerrar menú' : 'Abrir menú');
        document.body.style.overflow = open ? 'hidden' : '';
    });

    // Desplegable "Soluciones" (clic en móvil y teclado)
    document.querySelectorAll('.menu-drop > button').forEach(btn => {
        btn.addEventListener('click', () => {
            const drop = btn.parentElement;
            const open = drop.classList.toggle('is-open');
            btn.setAttribute('aria-expanded', String(open));
        });
    });
    document.addEventListener('click', e => {
        document.querySelectorAll('.menu-drop.is-open').forEach(d => {
            if (!d.contains(e.target) && window.innerWidth > 960) d.classList.remove('is-open');
        });
    });

    // Animación al aparecer en pantalla
    const items = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
        items.forEach((el, i) => {
            el.style.transitionDelay = `${(i % 4) * 80}ms`;
            io.observe(el);
        });
    } else {
        items.forEach(el => el.classList.add('is-visible'));
    }

    // Contador animado de cifras (+20.000, 24/7...)
    const counters = document.querySelectorAll('[data-count]');
    const animate = el => {
        const raw = el.dataset.count;
        const match = raw.match(/^(\D*)([\d.]+)(.*)$/);
        if (!match || raw.includes('/')) return;
        const [, pre, num, post] = match;
        const target = parseInt(num.replace(/\./g, ''), 10);
        const start = performance.now();
        const dur = 1600;
        const step = now => {
            const p = Math.min((now - start) / dur, 1);
            const val = Math.round(target * (1 - Math.pow(1 - p, 3)));
            el.textContent = pre + val.toLocaleString('es-EC').replace(/,/g, '.') + post;
            if (p < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    };
    if ('IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
        const co = new IntersectionObserver(entries => {
            entries.forEach(e => { if (e.isIntersecting) { animate(e.target); co.unobserve(e.target); } });
        }, { threshold: 0.6 });
        counters.forEach(c => co.observe(c));
    }

    // Puntos del carrusel de servicios (celular)
    const track = document.querySelector('[data-track]');
    const dots = document.querySelector('[data-dots]');
    if (track && dots) {
        const cards = [...track.children];
        cards.forEach(() => dots.appendChild(document.createElement('span')));
        const update = () => {
            const i = Math.round(track.scrollLeft / (cards[0].offsetWidth + 12));
            [...dots.children].forEach((d, n) => d.classList.toggle('is-active', n === i));
        };
        update();
        track.addEventListener('scroll', update, { passive: true });
    }
})();

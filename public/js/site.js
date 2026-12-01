/*
 * National Heart Hospital – front-end behaviour for page blocks.
 * Plain JavaScript; the only dependency is Swiper (loaded before this file).
 */
(function () {
    'use strict';

    const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));
    const settingsOf = (el) => {
        try { return JSON.parse(el.getAttribute('data-settings') || '{}'); } catch (e) { return {}; }
    };
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ---------------------------------------------- entrance animations */
    function initAnimations() {
        const els = $$('.nh-invisible');
        if (!els.length) return;
        const reveal = (el) => {
            const s = settingsOf(el);
            const name = s._animation || s.animation;
            const delay = parseInt(s._animation_delay || s.animation_delay || 0, 10);
            setTimeout(() => {
                el.classList.remove('nh-invisible');
                if (!reduceMotion && name && name !== 'none') el.classList.add('animated', name);
            }, delay);
        };
        if (!('IntersectionObserver' in window)) return els.forEach(reveal);
        const io = new IntersectionObserver((entries) => {
            entries.forEach((en) => {
                if (en.isIntersecting) { reveal(en.target); io.unobserve(en.target); }
            });
        }, { rootMargin: '0px 0px -40px 0px' });
        els.forEach((el) => io.observe(el));
    }

    /* -------------------------------------------------------- counters */
    function initCounters() {
        const els = $$('.nh-counter-number');
        if (!els.length) return;
        const fmt = (n, delim, decimals) => {
            const parts = n.toFixed(decimals).split('.');
            if (delim) parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, delim);
            return parts.join('.');
        };
        const run = (el) => {
            const from = parseFloat(el.dataset.fromValue || 0);
            const to = parseFloat(el.dataset.toValue || 0);
            const dur = parseInt(el.dataset.duration || 2000, 10);
            const decimals = (String(el.dataset.toValue).split('.')[1] || '').length;
            const delim = el.dataset.delimiter || '';
            if (reduceMotion) { el.textContent = fmt(to, delim, decimals); return; }
            const start = performance.now();
            const step = (t) => {
                const p = Math.min(1, (t - start) / dur);
                el.textContent = fmt(from + (to - from) * p, delim, decimals);
                if (p < 1) requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
        };
        const io = new IntersectionObserver((entries) => {
            entries.forEach((en) => { if (en.isIntersecting) { run(en.target); io.unobserve(en.target); } });
        });
        els.forEach((el) => io.observe(el));
    }

    /* ------------------------------------------------------- accordion */
    function initAccordions() {
        document.addEventListener('click', (e) => {
            const toggler = e.target.closest('[data-nh-toggle="collapse"]');
            if (!toggler) return;
            e.preventDefault();
            const card = toggler.closest('.nhk-card');
            const panel = document.getElementById(toggler.getAttribute('aria-controls'));
            if (!card || !panel) return;
            const open = !panel.classList.contains('show');
            const parentSel = panel.getAttribute('data-parent');
            if (open && parentSel) {
                $$('.collapse.show', document.querySelector(parentSel)).forEach((p) => {
                    if (p === panel) return;
                    p.classList.remove('show');
                    const c = p.closest('.nhk-card');
                    c && c.classList.remove('active');
                    const t = c && c.querySelector('[data-nh-toggle]');
                    if (t) { t.classList.add('collapsed'); t.setAttribute('aria-expanded', 'false'); }
                });
            }
            panel.classList.toggle('show', open);
            card.classList.toggle('active', open);
            toggler.classList.toggle('collapsed', !open);
            toggler.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    /* ------------------------------------------------------- nav menu */
    function initMenus() {
        $$('[data-nh-navmenu]').forEach((nav) => {
            const panel = nav.querySelector('.nhk-menu-container');
            const overlay = nav.querySelector('.nhk-menu-overlay');
            const burger = nav.querySelector('.nhk-menu-hamburger');
            const bp = parseInt(nav.dataset.responsiveBreakpoint || 1024, 10);
            const isMobile = () => window.innerWidth <= bp;
            const setOpen = (open) => {
                [panel, overlay].forEach((el) => el && el.classList.toggle('active', open));
                burger && burger.setAttribute('aria-expanded', open ? 'true' : 'false');
                document.body.classList.toggle('nh-menu-open', open);
            };
            $$('.nhk-menu-toggler', nav).forEach((b) => b.addEventListener('click', (e) => {
                e.preventDefault();
                setOpen(!panel.classList.contains('active'));
            }));
            document.addEventListener('keydown', (e) => { if (e.key === 'Escape') setOpen(false); });

            // Sub-menus: tap to open on small screens; on desktop, items with "#" links open on click too.
            $$('.nhk-dropdown-has > a', nav).forEach((a) => {
                a.addEventListener('click', (e) => {
                    const href = a.getAttribute('href');
                    const onIndicator = e.target.closest('.nhk-submenu-indicator');
                    if (!isMobile() && href && href !== '#' && !onIndicator) return;
                    if (isMobile() || href === '#' || onIndicator) {
                        e.preventDefault();
                        const sub = a.parentElement.querySelector(':scope > .nhk-submenu-panel');
                        if (!sub) return;
                        const open = !sub.classList.contains('nhk-dropdown-open');
                        sub.classList.toggle('nhk-dropdown-open', open);
                        a.setAttribute('aria-expanded', open ? 'true' : 'false');
                    }
                });
            });
            // Keyboard users on desktop: show sub-menus while focus is inside
            $$('.nhk-dropdown-has', nav).forEach((li) => {
                li.addEventListener('focusin', () => !isMobile() && li.classList.add('nh-focus-within'));
                li.addEventListener('focusout', (e) => { if (!li.contains(e.relatedTarget)) li.classList.remove('nh-focus-within'); });
            });
        });
    }

    /* --------------------------------------------------------- sliders */
    function initSliders() {
        if (typeof Swiper === 'undefined') return;

        $$('[data-nh-testimonials]').forEach((wrap) => {
            let c = {};
            try { c = JSON.parse(wrap.getAttribute('data-config') || '{}'); } catch (e) { /* defaults */ }
            const el = wrap.querySelector('.swiper');
            const bps = {};
            Object.entries(c.breakpoints || {}).forEach(([w, v]) => { bps[w] = { slidesPerView: +v.slidesPerView || 1, slidesPerGroup: +v.slidesPerGroup || 1, spaceBetween: +v.spaceBetween || 0 }; });
            new Swiper(el, {
                slidesPerView: +c.slidesPerView || 1,
                slidesPerGroup: +c.slidesPerGroup || 1,
                spaceBetween: +c.spaceBetween || 0,
                loop: !!c.loop,
                speed: +c.speed || 600,
                autoplay: c.autoplay && !reduceMotion ? { delay: +c.autoplaySpeed || 5000, pauseOnMouseEnter: !!c.pauseOnHover, disableOnInteraction: false } : false,
                pagination: c.dots ? { el: wrap.querySelector('.swiper-pagination'), clickable: true } : false,
                breakpoints: bps,
            });
        });

        $$('[data-nh-carousel]').forEach((el) => {
            const host = el.closest('[data-settings]');
            const s = host ? settingsOf(host) : {};
            const show = +s.slides_to_show || 3;
            const space = s.image_spacing_custom && s.image_spacing_custom.size !== '' ? +s.image_spacing_custom.size : 20;
            new Swiper(el, {
                slidesPerView: Math.min(2, show),
                slidesPerGroup: +s.slides_to_scroll || 1,
                spaceBetween: Math.min(space, 30),
                loop: s.infinite === 'yes',
                speed: +s.speed || 500,
                autoplay: s.autoplay === 'yes' && !reduceMotion ? { delay: +s.autoplay_speed || 5000, pauseOnMouseEnter: s.pause_on_hover === 'yes', disableOnInteraction: s.pause_on_interaction === 'yes' } : false,
                pagination: ['dots', 'both'].includes(s.navigation) ? { el: el.querySelector('.swiper-pagination'), clickable: true } : false,
                breakpoints: { 768: { slidesPerView: Math.min(3, show), spaceBetween: Math.min(space, 50) }, 1025: { slidesPerView: show, spaceBetween: space } },
            });
        });
    }

    /* ------------------------------------- container background slideshow */
    function initSlideshows() {
        $$('[data-element_type="container"][data-settings]').forEach((el) => {
            const s = settingsOf(el);
            if (s.background_background !== 'slideshow' || !(s.background_slideshow_gallery || []).length) return;
            const wrap = document.createElement('div');
            wrap.className = 'nh-background-slideshow nh-bg-slideshow';
            wrap.setAttribute('aria-hidden', 'true');
            const slides = s.background_slideshow_gallery.map((img, i) => {
                const d = document.createElement('div');
                d.className = 'nh-background-slideshow__slide' + (i === 0 ? ' is-active' : '');
                const inner = document.createElement('div');
                inner.className = 'nh-background-slideshow__slide__image';
                inner.style.backgroundImage = 'url("' + img.url + '")';
                if (s.background_slideshow_ken_burns === 'yes') inner.classList.add('nh-ken-burns');
                d.appendChild(inner);
                wrap.appendChild(d);
                return d;
            });
            el.insertBefore(wrap, el.firstChild);
            if (slides.length < 2 || reduceMotion) return;
            let i = 0;
            const ms = +s.background_slideshow_slide_duration || 5000;
            setInterval(() => {
                slides[i].classList.remove('is-active');
                i = (i + 1) % slides.length;
                slides[i].classList.add('is-active');
            }, ms);
        });
    }

    /* --------------------------------------------- lightbox & video popup */
    let modal;
    function openModal(content, gallery, index) {
        if (!modal) {
            modal = document.createElement('div');
            modal.className = 'nh-modal';
            modal.setAttribute('role', 'dialog');
            modal.setAttribute('aria-modal', 'true');
            modal.innerHTML = '<button class="nh-modal__close" aria-label="Close">×</button><button class="nh-modal__prev" aria-label="Previous">‹</button><div class="nh-modal__body"></div><button class="nh-modal__next" aria-label="Next">›</button>';
            document.body.appendChild(modal);
            modal.addEventListener('click', (e) => { if (e.target === modal || e.target.closest('.nh-modal__close')) closeModal(); });
            modal.querySelector('.nh-modal__prev').addEventListener('click', () => step(-1));
            modal.querySelector('.nh-modal__next').addEventListener('click', () => step(1));
            document.addEventListener('keydown', (e) => {
                if (!modal.classList.contains('is-open')) return;
                if (e.key === 'Escape') closeModal();
                if (e.key === 'ArrowLeft') step(-1);
                if (e.key === 'ArrowRight') step(1);
            });
        }
        modal._gallery = gallery || null;
        modal._index = index || 0;
        modal.classList.toggle('has-nav', !!(gallery && gallery.length > 1));
        modal.querySelector('.nh-modal__body').innerHTML = '';
        modal.querySelector('.nh-modal__body').appendChild(content);
        modal.classList.add('is-open');
        document.body.style.overflow = 'hidden';
        modal.querySelector('.nh-modal__close').focus();
    }
    function closeModal() {
        modal.classList.remove('is-open');
        modal.querySelector('.nh-modal__body').innerHTML = '';
        document.body.style.overflow = '';
    }
    function imageEl(src) {
        const img = document.createElement('img');
        img.src = src;
        img.alt = '';
        return img;
    }
    function step(d) {
        const g = modal._gallery;
        if (!g || g.length < 2) return;
        modal._index = (modal._index + d + g.length) % g.length;
        modal.querySelector('.nh-modal__body').replaceChildren(imageEl(g[modal._index]));
    }

    function initLightbox() {
        document.addEventListener('click', (e) => {
            const video = e.target.closest('[data-nh-video]');
            if (video) {
                e.preventDefault();
                const f = document.createElement('iframe');
                f.src = video.getAttribute('data-nh-video');
                f.allow = 'autoplay; fullscreen; picture-in-picture';
                f.allowFullscreen = true;
                f.className = 'nh-modal__video';
                openModal(f);
                return;
            }
            const a = e.target.closest('a[data-nh-lightbox]');
            if (!a || a.getAttribute('data-nh-lightbox') === 'no') return;
            const href = a.getAttribute('href') || '';
            if (!/\.(jpe?g|png|gif|webp|avif|svg)(\?.*)?$/i.test(href)) return;
            e.preventDefault();
            const group = a.getAttribute('data-nh-lightbox-group');
            const links = group ? $$('a[data-nh-lightbox-group="' + group + '"]') : [a];
            const gallery = links.map((l) => l.getAttribute('href'));
            openModal(imageEl(href), gallery, Math.max(0, links.indexOf(a)));
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        initAnimations();
        initCounters();
        initAccordions();
        initMenus();
        initSliders();
        initSlideshows();
        initLightbox();
    });
})();

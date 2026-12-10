/**
 * Property landing page behaviour.
 *
 * - Keeps the sticky section nav below the custom header.
 * - Highlights the active section while scrolling.
 * - Opens the gallery / plan images in a lightweight lightbox.
 * - Closes other FAQ items when one is opened.
 */
(function () {
    'use strict';

    var body = document.body;
    if (!body.classList.contains('single-property')) return;
    if (!document.querySelector('.ht-lp')) return;

    var header = null;
    function findVisibleHeader() {
        var headers = document.querySelectorAll('.ht-header-desktop-tablet, .ht-header-mobile');
        for (var i = 0; i < headers.length; i++) {
            if (window.getComputedStyle(headers[i]).display !== 'none') {
                header = headers[i];
                return;
            }
        }
        header = null;
    }
    var nav = document.getElementById('htLpNav');
    var lightbox = document.getElementById('htLpLightbox');
    var lightboxImg = lightbox ? lightbox.querySelector('img') : null;
    var lightboxClose = lightbox ? lightbox.querySelector('.ht-lp-lightbox-close') : null;
    var lightboxItems = [];
    var lightboxIndex = -1;
    var lastFocused = null;

    function setHeaderHeight() {
        findVisibleHeader();
        if (!header) return;
        var height = Math.round(header.getBoundingClientRect().height);
        if (height > 0) {
            body.style.setProperty('--ht-lp-header-h', height + 'px');
        }
    }

    function setSmoothScrolling() {
        var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (!reduced) {
            document.documentElement.classList.add('ht-lp-smooth');
        }
    }

    function initActiveNav() {
        if (!nav) return;
        var links = Array.prototype.slice.call(nav.querySelectorAll('a[href^="#"]'));
        var sections = links.map(function (link) {
            var target = document.querySelector(link.getAttribute('href'));
            return target ? { link: link, section: target } : null;
        }).filter(Boolean);

        if (!sections.length) return;

        function setActive(id) {
            sections.forEach(function (item) {
                item.link.classList.toggle('is-active', item.section.id === id);
            });
        }

        if ('IntersectionObserver' in window) {
            var observer = new IntersectionObserver(function (entries) {
                var visible = entries.filter(function (entry) {
                    return entry.isIntersecting;
                }).sort(function (a, b) {
                    return a.boundingClientRect.top - b.boundingClientRect.top;
                });
                if (visible.length) {
                    setActive(visible[0].target.id);
                }
            }, {
                rootMargin: '-25% 0px -60% 0px',
                threshold: 0
            });
            sections.forEach(function (item) {
                observer.observe(item.section);
            });
        }

        sections.forEach(function (item) {
            item.link.addEventListener('click', function () {
                setActive(item.section.id);
            });
        });
    }

    function closeLightbox() {
        if (!lightbox) return;
        lightbox.classList.remove('is-open');
        lightbox.setAttribute('aria-hidden', 'true');
        body.classList.remove('ht-lp-lightbox-open');
        if (lightboxImg) {
            lightboxImg.removeAttribute('src');
            lightboxImg.alt = '';
        }
        if (lastFocused && typeof lastFocused.focus === 'function') {
            lastFocused.focus();
        }
    }

    function showLightboxItem(index) {
        if (!lightboxItems.length) return;
        if (index < 0) index = lightboxItems.length - 1;
        if (index >= lightboxItems.length) index = 0;
        lightboxIndex = index;
        var item = lightboxItems[lightboxIndex];
        if (lightboxImg) {
            lightboxImg.src = item.full;
            lightboxImg.alt = item.alt || '';
        }
        lightbox.classList.add('is-open');
        lightbox.setAttribute('aria-hidden', 'false');
        body.classList.add('ht-lp-lightbox-open');
        if (lightboxClose) lightboxClose.focus();
    }

    function initLightbox() {
        if (!lightbox || !lightboxImg) return;
        var closeBtn = lightboxClose;
        var prev = document.createElement('button');
        var next = document.createElement('button');
        prev.type = 'button';
        prev.className = 'ht-lp-lightbox-nav ht-lp-lightbox-prev';
        prev.setAttribute('aria-label', 'Previous image');
        prev.innerHTML = '&#8249;';
        next.type = 'button';
        next.className = 'ht-lp-lightbox-nav ht-lp-lightbox-next';
        next.setAttribute('aria-label', 'Next image');
        next.innerHTML = '&#8250;';
        lightbox.appendChild(prev);
        lightbox.appendChild(next);

        function refreshItems() {
            lightboxItems = Array.prototype.slice.call(document.querySelectorAll('[data-lightbox-item]')).map(function (el) {
                var img = el.querySelector('img');
                return {
                    full: el.getAttribute('data-full') || (img ? img.src : ''),
                    alt: img ? img.alt : ''
                };
            });
        }

        document.addEventListener('click', function (event) {
            var trigger = event.target.closest('[data-lightbox-item]');
            if (!trigger) return;
            event.preventDefault();
            refreshItems();
            lastFocused = trigger;
            var full = trigger.getAttribute('data-full') || '';
            var index = -1;
            lightboxItems.forEach(function (item, i) {
                if (item.full === full) index = i;
            });
            showLightboxItem(index);
        });

        closeBtn.addEventListener('click', closeLightbox);
        prev.addEventListener('click', function (event) {
            event.stopPropagation();
            showLightboxItem(lightboxIndex - 1);
        });
        next.addEventListener('click', function (event) {
            event.stopPropagation();
            showLightboxItem(lightboxIndex + 1);
        });
        lightbox.addEventListener('click', function (event) {
            if (event.target === lightbox) closeLightbox();
        });
        document.addEventListener('keydown', function (event) {
            if (!lightbox.classList.contains('is-open')) return;
            if (event.key === 'Escape') closeLightbox();
            if (event.key === 'ArrowLeft') showLightboxItem(lightboxIndex - 1);
            if (event.key === 'ArrowRight') showLightboxItem(lightboxIndex + 1);
        });
    }

    function initFaqAccordion() {
        var faqs = document.querySelectorAll('.ht-lp-faq');
        faqs.forEach(function (faq) {
            faq.addEventListener('toggle', function () {
                if (!faq.open) return;
                faqs.forEach(function (other) {
                    if (other !== faq) other.open = false;
                });
            });
        });
    }

    function initContactAnchor() {
        var params = new URLSearchParams(window.location.search);
        var status = params.get('contact');
        if (status !== 'success' && status !== 'invalid') return;
        var target = document.getElementById('enquire');
        if (!target) return;
        window.setTimeout(function () {
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }, 250);
    }

    setHeaderHeight();
    setSmoothScrolling();
    initActiveNav();
    initLightbox();
    initFaqAccordion();
    initContactAnchor();

    var resizeTimer = null;
    window.addEventListener('resize', function () {
        window.clearTimeout(resizeTimer);
        resizeTimer = window.setTimeout(setHeaderHeight, 120);
    });
})();

document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    function documentLanguages(element) {
        try {
            var languages = JSON.parse(element.dataset.filterableLanguages);
            if (!Array.isArray(languages)) return new Set();
            return new Set(languages.filter(function (language) {
                return language && typeof language.slug === 'string' && language.slug !== '';
            }).map(function (language) { return language.slug; }));
        } catch (error) {
            return new Set();
        }
    }

    document.querySelectorAll('[data-documents-root]').forEach(function (root) {
        var buttons = Array.from(root.querySelectorAll('[data-documents-lang]'));
        var sections = Array.from(root.querySelectorAll('[data-documents-section]'));
        var products = Array.from(root.querySelectorAll('[data-documents-product]'));
        var groups = Array.from(root.querySelectorAll('[data-documents-group]'));
        var nav = root.querySelector('[data-documents-nav]');
        var navItems = Array.from(root.querySelectorAll('[data-documents-nav-item]')).map(function (item) {
            var link = item.querySelector('a');
            return { element: item, link: link, section: document.getElementById(link.hash.slice(1)) };
        });
        var status = root.querySelector('[data-documents-status]');
        var entries = Array.from(root.querySelectorAll('[data-product-document]')).map(function (element) {
            var globe = element.querySelector('[data-document-globe]');
            if (globe) {
                var reset = function () { delete globe.dataset.dismissed; };
                globe.addEventListener('focus', reset);
                globe.addEventListener('mouseenter', reset);
                globe.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape') {
                        globe.dataset.dismissed = '';
                        event.stopPropagation();
                    }
                });
            }
            return {
                element: element,
                globe: globe,
                languages: documentLanguages(element),
                badges: Array.from(element.querySelectorAll('[data-document-badge]')),
            };
        });

        function setCurrent(section) {
            navItems.forEach(function (item) {
                var active = !item.element.hidden && item.section === section;
                item.link.classList.toggle('active', active);
                if (active) item.link.setAttribute('aria-current', 'location');
                else item.link.removeAttribute('aria-current');
            });
        }

        function updateCurrentFromScroll() {
            var current = null;
            sections.some(function (section) {
                if (section.hidden) return false;
                if (!current || section.getBoundingClientRect().top <= 148) {
                    current = section;
                    return false;
                }
                return true;
            });
            setCurrent(current);
        }

        function updateContainers(containers, selector) {
            containers.forEach(function (container) { container.hidden = !container.querySelector(selector); });
        }

        function select(language) {
            var all = language === '';
            var visibleCount = 0;
            entries.forEach(function (entry) {
                var visible = all || entry.languages.has(language);
                entry.element.hidden = !visible;
                if (visible) visibleCount++;
                if (entry.globe) entry.globe.hidden = !all;
                entry.badges.forEach(function (badge) {
                    badge.hidden = all ? !!entry.globe : badge.dataset.documentBadge !== language;
                });
            });
            updateContainers(groups, '[data-product-document]:not([hidden])');
            updateContainers(products, '[data-documents-group]:not([hidden])');
            updateContainers(sections, '[data-documents-product]:not([hidden])');
            buttons.forEach(function (button) {
                var active = button.dataset.documentsLang === language;
                button.classList.toggle('active', active);
                button.setAttribute('aria-pressed', String(active));
            });
            navItems.forEach(function (item) { item.element.hidden = !item.section || item.section.hidden; });
            if (nav) nav.hidden = !navItems.some(function (item) { return !item.element.hidden; });
            if (status) status.textContent = root.dataset.documentsCountLabel + ': ' + visibleCount;

            var target = sections.find(function (section) { return '#' + section.id === window.location.hash; });
            if (target && target.hidden) {
                window.history.replaceState(window.history.state, '', window.location.pathname + window.location.search);
            }
            updateCurrentFromScroll();
        }

        buttons.forEach(function (button) {
            button.addEventListener('click', function () { select(button.dataset.documentsLang); });
        });
        navItems.forEach(function (item) {
            // Il browser (o il layout) gestisce lo scroll; qui solo lo stato visivo.
            item.link.addEventListener('click', function () { setCurrent(item.section); });
        });
        if (navItems.length) {
            var pending = false;
            window.addEventListener('scroll', function () {
                if (pending) return;
                pending = true;
                window.requestAnimationFrame(function () {
                    pending = false;
                    updateCurrentFromScroll();
                });
            }, { passive: true });
        }
        var hasEnglish = buttons.some(function (button) { return button.dataset.documentsLang === 'inglese'; });
        select(root.dataset.documentsLanguage !== 'it' && hasEnglish ? 'inglese' : '');
    });
});

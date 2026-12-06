document.addEventListener('DOMContentLoaded', function () {
    var config = window.toroProductDocumentsFilter || {};
    var allLabel = config.allLanguages || 'All languages';
    var documentsLabel = config.documentsLabel || 'Documents';

    function documentLanguages(item) {
        try {
            var values = JSON.parse(item.dataset.filterableLanguages);
            return Array.isArray(values) ? values.filter(function (value) {
                return value && typeof value.slug === 'string' && value.slug !== '';
            }).map(function (value) { return value.slug; }) : [];
        } catch (error) {
            return [];
        }
    }

    document.querySelectorAll('[data-product-documents-sidebar]').forEach(function (sidebar) {
        function scoped(selector) {
            return Array.from(sidebar.querySelectorAll(selector)).filter(function (element) {
                return element.closest('[data-product-documents-sidebar]') === sidebar;
            });
        }

        scoped('[data-document-globe]').forEach(function (globe) {
            var reset = function () { delete globe.dataset.dismissed; };
            globe.addEventListener('focus', reset);
            globe.addEventListener('mouseenter', reset);
            globe.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    globe.dataset.dismissed = '';
                    event.stopPropagation();
                }
            });
        });

        var filter = scoped('[data-product-documents-filter]')[0];
        var controls = filter && filter.querySelector('[data-product-documents-filter-controls]');
        if (!controls) return;

        var options = new Map();
        var documents = scoped('[data-product-document]').map(function (item) {
            var badges = new Map(Array.from(item.querySelectorAll('[data-document-badge]')).map(function (badge) {
                return [badge.dataset.documentBadge, badge];
            }));
            var languages = new Set(documentLanguages(item));
            languages.forEach(function (slug) {
                var badge = badges.get(slug);
                if (!options.has(slug)) {
                    options.set(slug, { label: (badge && badge.dataset.label) || slug, badge: badge, count: 0 });
                }
                options.get(slug).count++;
            });
            return { element: item, languages: languages, badges: badges, globe: item.querySelector('[data-document-globe]') };
        });
        var videos = scoped('[data-product-video][data-lang]').filter(function (item) { return item.dataset.lang; });
        videos.forEach(function (video) {
            var slug = video.dataset.lang;
            if (options.has(slug)) return;
            var flag = video.querySelector('img.lang-flag, .lang-flag-label');
            options.set(slug, { label: (flag && (flag.alt || flag.textContent.trim())) || slug, flag: flag, count: 0 });
        });
        if (!options.size) return;

        var card = scoped('[data-product-documents-card]')[0];
        var sections = scoped('[data-product-documents-section]');
        var documentContainer = scoped('[data-product-documents-container]')[0];
        var videoSection = scoped('.toro-layout-videos-section')[0];
        controls.setAttribute('role', 'group');
        controls.setAttribute('aria-label', config.chooseLanguage || 'Choose language');

        function select(language) {
            var all = language === '';
            documents.forEach(function (document) {
                // Gli elementi del tipo senza lingua restano disponibili in Tutte.
                document.element.hidden = !all && !document.languages.has(language);
                if (document.globe) document.globe.hidden = !all;
                document.badges.forEach(function (badge, slug) {
                    badge.hidden = all ? !!document.globe : slug !== language;
                });
            });
            sections.forEach(function (section) {
                section.hidden = !section.querySelector('[data-product-document]:not([hidden])');
            });
            var noDocuments = !sections.some(function (section) { return !section.hidden; });
            if (card) card.hidden = noDocuments;
            if (documentContainer) documentContainer.hidden = noDocuments;
            videos.forEach(function (video) { video.hidden = !all && video.dataset.lang !== language; });
            if (videoSection && videos.length) videoSection.hidden = !videos.some(function (video) { return !video.hidden; });
            Array.from(controls.querySelectorAll('button')).forEach(function (button) {
                var active = button.dataset.lang === language;
                button.classList.toggle('active', active);
                button.setAttribute('aria-pressed', String(active));
            });
        }

        function addButton(slug, option) {
            var button = document.createElement('button');
            button.type = 'button';
            button.className = 'filter-flag btn btn-sm btn-outline-secondary p-1';
            button.dataset.lang = slug;
            button.dataset.documentCount = option.count;
            button.title = option.label;
            button.setAttribute('aria-label', option.label + ' — ' + documentsLabel + ': ' + option.count);
            var visual = document.createElement('span');
            visual.setAttribute('aria-hidden', 'true');
            if (!slug) {
                var globe = document.createElement('i');
                globe.className = 'bi bi-globe2';
                visual.appendChild(globe);
            } else if (option.badge) {
                Array.from(option.badge.childNodes).forEach(function (node) { visual.appendChild(node.cloneNode(true)); });
            } else if (option.flag) {
                visual.appendChild(option.flag.cloneNode(true));
            } else {
                visual.textContent = option.label;
            }
            button.appendChild(visual);
            if (option.count > 0) {
                var count = document.createElement('span');
                count.className = 'ms-1';
                count.setAttribute('aria-hidden', 'true');
                count.textContent = option.count;
                button.appendChild(count);
            }
            button.addEventListener('click', function () { select(slug); });
            controls.appendChild(button);
        }

        var order = config.order || {};
        var languages = Array.from(options.keys()).sort(function (a, b) {
            return (order[a] ?? Number.MAX_SAFE_INTEGER) - (order[b] ?? Number.MAX_SAFE_INTEGER)
                || options.get(a).label.localeCompare(options.get(b).label, undefined, { sensitivity: 'base' })
                || a.localeCompare(b);
        });
        languages.forEach(function (slug) { addButton(slug, options.get(slug)); });
        addButton('', { label: allLabel, count: documents.length });
        filter.hidden = false;
        select(config.currentLang === 'en' && options.has('inglese') ? 'inglese'
            : (sidebar.dataset.productDocumentsDefault === 'all' ? '' : languages[0]));
    });
});

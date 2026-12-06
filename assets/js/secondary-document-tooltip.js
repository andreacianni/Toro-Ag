document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-secondary-document-globe]').forEach(function (badge) {
        function reset() { delete badge.dataset.dismissed; }
        badge.addEventListener('focus', reset);
        badge.addEventListener('mouseenter', reset);
        badge.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                badge.dataset.dismissed = '';
                event.stopPropagation();
            }
        });
    });
});

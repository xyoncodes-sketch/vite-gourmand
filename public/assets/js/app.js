/**
 * Vite & Gourmand — front-end scripts.
 */
'use strict';

document.addEventListener('DOMContentLoaded', () => {
    initMenuFilters();
});

/**
 * Dynamic menu filtering via AJAX (no page reload). Fetches the rendered
 * cards partial from /menus/filter and swaps the results container.
 */
function initMenuFilters() {
    const form = document.getElementById('menu-filters');
    const results = document.getElementById('menu-results');
    const status = document.getElementById('menu-status');
    if (!form || !results) {
        return;
    }

    let timer = null;

    const apply = () => {
        const params = new URLSearchParams(new FormData(form)).toString();
        if (status) { status.textContent = 'Mise à jour des menus…'; }

        fetch('/menus/filter?' + params, { headers: { 'X-Requested-With': 'fetch' } })
            .then((r) => {
                if (!r.ok) { throw new Error('Erreur réseau'); }
                return r.text();
            })
            .then((html) => {
                results.innerHTML = html;
                if (status) {
                    const count = results.querySelectorAll('article.card').length;
                    status.textContent = count + ' menu(s) trouvé(s).';
                }
            })
            .catch(() => {
                if (status) { status.textContent = 'Impossible de charger les menus.'; }
            });
    };

    // Debounce typing; react immediately to selects/reset.
    form.addEventListener('input', (e) => {
        clearTimeout(timer);
        const delay = e.target.tagName === 'SELECT' ? 0 : 300;
        timer = setTimeout(apply, delay);
    });
    form.addEventListener('reset', () => setTimeout(apply, 0));
}

/**
 * Vite & Gourmand — front-end scripts.
 */
'use strict';

document.addEventListener('DOMContentLoaded', () => {
    initMenuFilters();
    initOrderQuote();
});

/**
 * Live order price breakdown. Posts the current form values to the quote
 * endpoint and updates the summary table before the order is validated.
 */
function initOrderQuote() {
    const form = document.getElementById('order-form');
    const summary = document.getElementById('price-summary');
    if (!form || !summary) {
        return;
    }

    const money = (n) => Number(n).toLocaleString('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' €';
    const set = (field, value) => {
        const el = summary.querySelector('[data-field="' + field + '"]');
        if (el) { el.textContent = value; }
    };
    let timer = null;

    const refresh = () => {
        const body = new URLSearchParams({
            menu_id: form.dataset.menuId,
            nb_personnes: form.querySelector('#nb_personnes').value || '0',
            ville_livraison: form.querySelector('#ville_livraison').value || '',
            distance_km: form.querySelector('#distance_km').value || '0',
        });

        fetch(form.dataset.quoteUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'fetch' },
            body: body.toString(),
        })
            .then((r) => r.json())
            .then((d) => {
                if (d.error) { return; }
                set('nb', d.nb_personnes);
                set('prix_menu', money(d.prix_menu));
                set('prix_livraison', d.prix_livraison > 0 ? money(d.prix_livraison) : 'Offerte');
                set('prix_total', money(d.prix_total));
                const remiseRow = summary.querySelector('[data-row="remise"]');
                if (remiseRow) {
                    remiseRow.hidden = !d.remise_appliquee;
                    set('remise', '− ' + money(d.remise));
                }
                // Show/hide the distance field depending on the city.
                const distWrap = document.getElementById('distance-wrap');
                if (distWrap) { distWrap.style.display = d.hors_bordeaux ? '' : 'none'; }
            })
            .catch(() => {});
    };

    form.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(refresh, 250);
    });
    refresh();
}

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

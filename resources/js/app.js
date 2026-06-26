import './bootstrap';
import 'bootstrap-icons/font/bootstrap-icons.css';
import 'bootstrap/dist/js/bootstrap.bundle.min.js';

document.addEventListener('click', async function (e) {
    const btn = e.target.closest('.js-favorite-toggle');
    if (!btn) return;

    e.preventDefault();
    e.stopPropagation();

    if (!window.routes || !window.routes.favoriteToggle) {
        console.error('Lipsește window.routes.favoriteToggle din layout.');
        return;
    }

    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    if (!csrf) {
        console.error('Lipsește meta csrf-token din layout.');
        return;
    }

    const productId = btn.dataset.productId;
    const removeCard = btn.dataset.removeCard === '1';

    btn.disabled = true;

    try {
        const res = await fetch(window.routes.favoriteToggle, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrf,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8'
            },
            body: new URLSearchParams({ product_id: productId })
        });
    
        if (res.status === 401) {
            window.location.href = window.routes.login || '/login';
            return;
        }

        const data = await res.json();

        const badge = document.getElementById('favorite-badge');
        if (badge && typeof data.count !== 'undefined') {
            badge.textContent = data.count;
            badge.classList.toggle('d-none', Number(data.count) === 0);
        }

        if (removeCard && data.favorited === false) {
            const card = btn.closest('.favorite-card');
            if (card) {
                card.classList.add('fade-out');
                setTimeout(() => {
                    card.remove();

                    if (document.querySelectorAll('.favorite-card').length === 0) {
                        const grid = document.getElementById('favorites-grid');
                        if (grid) {
                            grid.outerHTML = `<div class="alert alert-info mb-0">Nu ai adăugat încă produse la favorite.</div>`;
                        }
                    }
                }, 350);
            }
            return;
        }

        if (data.favorited) {
            btn.innerHTML = `<i class="bi bi-heart-fill me-1"></i> Elimină de la favorite`;
        } else {
            btn.innerHTML = `<i class="bi bi-heart me-1"></i> Adaugă la favorite`;
        }

    } catch (err) {
        console.error('Favorite error:', err);
    } finally {
        btn.disabled = false;
    }
});
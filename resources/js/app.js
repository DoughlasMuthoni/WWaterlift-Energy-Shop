import './bootstrap';

// ─── Dark mode ────────────────────────────────────────────────
(function () {
    const STORAGE_KEY = 'we-theme';
    const html = document.documentElement;

    function applyTheme(dark) {
        html.classList.toggle('dark', dark);
        localStorage.setItem(STORAGE_KEY, dark ? 'dark' : 'light');
        syncIcons(dark);
    }

    function syncIcons(dark) {
        document.querySelectorAll('.dm-sun').forEach(el => el.style.display  = dark ? '' : 'none');
        document.querySelectorAll('.dm-moon').forEach(el => el.style.display = dark ? 'none' : '');
    }

    document.addEventListener('DOMContentLoaded', function () {
        const isDark = html.classList.contains('dark');
        syncIcons(isDark);
        document.querySelectorAll('.dm-toggle').forEach(btn => {
            btn.addEventListener('click', () => applyTheme(!html.classList.contains('dark')));
        });
    });
})();
// ─────────────────────────────────────────────────────────────

// Alpine is bundled and started by Livewire's @livewireScripts tag.
// Importing and starting a second Alpine instance here causes the
// "Detected multiple instances of Alpine" warning, double click handlers,
// and duplicate /cart/add requests that produce intermittent 419 CSRF errors.

// Global cart-add handler — called from inline x-data on product cards.
// Using a global function avoids Alpine.data() named-component timing races with Livewire morphs.
window.cartAddProduct = async function (productId, ga4Item, ctx) {
    if (ctx.outOfStock || ctx.loading || ctx.added) return;
    ctx.loading = true;
    try {
        const csrfMeta = document.querySelector('meta[name=csrf-token]');
        const res = await fetch('/cart/add', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfMeta ? csrfMeta.content : '',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ product_id: productId, quantity: 1 }),
        });
        if (!res.ok) throw new Error('Request failed');
        const data = await res.json();
        ctx.added = true;
        window.gtmAddToCart(ga4Item);
        // Broadcast count update to cart icon Alpine state
        window.dispatchEvent(new CustomEvent('cart-updated', { detail: { count: data.count ?? 0 } }));
        // Refresh Livewire components (cart icon dropdown items, etc.)
        Livewire.dispatch('cart-updated');
        setTimeout(() => { ctx.added = false; }, 2000);
    } catch (e) {
        // silent fail
    } finally {
        ctx.loading = false;
    }
};

window.dataLayer = window.dataLayer || [];

window.gtmPush = function (event, data = {}) {
    window.dataLayer.push({ ecommerce: null });
    window.dataLayer.push({ event, ...data });
};

window.gtmAddToCart = function (item) {
    window.gtmPush('add_to_cart', {
        ecommerce: { currency: 'KES', value: item.price * item.quantity, items: [item] },
    });
};

window.gtmRemoveFromCart = function (item) {
    window.gtmPush('remove_from_cart', {
        ecommerce: { currency: 'KES', items: [item] },
    });
};

document.addEventListener('livewire:initialized', () => {
    Livewire.on('cart-item-added', (data) => {
        if (data[0]) window.gtmAddToCart(data[0]);
    });
    Livewire.on('cart-item-removed', (data) => {
        if (data[0]) window.gtmRemoveFromCart(data[0]);
    });
});

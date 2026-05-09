import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

// Register via Alpine.data() — accessible inside Livewire's sandboxed eval context.
// window.addToCartCard would not work there; Alpine.data() registrations always work.
Alpine.data('addToCartCard', (productId, ga4Item, outOfStock) => ({
    productId,
    ga4Item,
    outOfStock,
    loading: false,
    added: false,

    async addToCart() {
        if (this.outOfStock || this.loading || this.added) return;
        this.loading = true;
        try {
            const res = await fetch('/cart/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ product_id: this.productId, quantity: 1 }),
            });
            if (!res.ok) throw new Error('Request failed');
            const data = await res.json();
            this.added = true;
            window.gtmAddToCart(this.ga4Item);
            // Update badge instantly via Alpine, then re-render CartIcon via Livewire for dropdown items
            window.dispatchEvent(new CustomEvent('cart-updated', { detail: { count: data.count ?? 0 } }));
            Livewire.dispatch('cart-updated');
            setTimeout(() => { this.added = false; }, 2000);
        } catch (e) {
            // silent fail
        } finally {
            this.loading = false;
        }
    },
}));

Alpine.start();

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

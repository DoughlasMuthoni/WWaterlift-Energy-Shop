<?php

namespace App\Livewire;

use App\Services\CartService;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\On;
use Livewire\Component;

class CartIcon extends Component
{
    public int $count = 0;
    public array $items = [];
    public float $subtotal = 0.0;

    public function mount(CartService $cart): void
    {
        $this->loadCart($cart);
    }

    #[On('cart-updated')]
    public function refreshCart(CartService $cart): void
    {
        $this->loadCart($cart);
    }

    private function loadCart(CartService $cart): void
    {
        $cartModel = $cart->getCart();
        $this->count = $cartModel->items->sum('quantity');
        $this->subtotal = (float) $cartModel->items->sum(fn ($i) => $i->unit_price * $i->quantity);
        $this->items = $cartModel->items->map(fn ($item) => [
            'id'       => $item->id,
            'name'     => $item->product->name,
            'price'    => (float) $item->unit_price,
            'qty'      => $item->quantity,
            'subtotal' => (float) ($item->unit_price * $item->quantity),
            'image'    => $item->product->primary_image_path
                            ? Storage::url($item->product->primary_image_path)
                            : null,
            'url'      => route('products.show', [
                            'category' => $item->product->category->slug,
                            'product'  => $item->product->slug,
                          ]),
        ])->toArray();
    }

    public function render()
    {
        return view('livewire.cart-icon');
    }
}

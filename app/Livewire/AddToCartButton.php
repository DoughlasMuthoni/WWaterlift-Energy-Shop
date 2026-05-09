<?php

namespace App\Livewire;

use App\Models\Product;
use App\Services\CartService;
use Livewire\Component;

class AddToCartButton extends Component
{
    public Product $product;
    public int $quantity = 1;
    public bool $added = false;

    public function addToCart(CartService $cart): void
    {
        if ($this->quantity < 1) {
            $this->quantity = 1;
        }

        $cart->addItem($this->product, $this->quantity);

        $this->added = true;
        $this->dispatch('cart-updated');
        $this->dispatch('cart-item-added', $this->product->toGa4Item($this->quantity));

        $this->js("setTimeout(() => { \$wire.added = false }, 2000)");
    }

    public function render()
    {
        return view('livewire.add-to-cart-button');
    }
}

<?php

namespace App\Livewire;

use App\Services\CartService;
use Livewire\Component;

class CartPage extends Component
{
    public function removeItem(int $itemId, CartService $cart): void
    {
        $item = $cart->getCart()->items()->with('product.category')->find($itemId);

        if ($item) {
            $this->dispatch('cart-item-removed', $item->product->toGa4Item($item->quantity));
            $cart->removeItem($itemId);
            $this->dispatch('cart-updated');
        }
    }

    public function updateQuantity(int $itemId, int $quantity, CartService $cart): void
    {
        $cart->updateQuantity($itemId, $quantity);
        $this->dispatch('cart-updated');
    }

    public function render(CartService $cart)
    {
        $cartModel = $cart->getCart();
        return view('livewire.cart-page', [
            'cart' => $cartModel,
            'total' => $cart->total(),
        ]);
    }
}

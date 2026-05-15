<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\OrderItem;
use App\Services\CartService;
use App\Services\PesaPalService;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;

class CheckoutForm extends Component
{
    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $address = '';
    public string $county = '';
    public bool $addressSaved = false;
    public bool $installationRequested = false;
    public string $installationNotes = '';

    public function mount(): void
    {
        if (auth()->check()) {
            $user = auth()->user();
            $this->name = $user->name;
            $this->email = $user->email;
            $this->phone = $user->phone ?? '';

            if ($user->shipping_address) {
                $this->address = $user->shipping_address['address'] ?? '';
                $this->county = $user->shipping_address['county'] ?? '';
            }
        }
    }

    public function saveAddress(): void
    {
        $this->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:255'],
            'county' => ['required', 'string', 'max:60'],
        ]);

        $this->addressSaved = true;

        $this->js("dataLayer.push({ecommerce:null}); dataLayer.push({event:'add_shipping_info', ecommerce:{currency:'KES'}});");
    }

    public function proceedToPayment(CartService $cart, PesaPalService $pesaPal): void
    {
        if (!$this->addressSaved) {
            $this->saveAddress();
        }

        $cartModel = $cart->getCart()->load(['items.product']);

        if ($cartModel->items->isEmpty()) {
            $this->addError('cart', 'Your cart is empty.');
            return;
        }

        $subtotal = $cart->total();
        $shippingCost = 0;
        $total = $subtotal + $shippingCost;

        $order = Order::create([
            'reference' => Order::generateReference(),
            'user_id' => auth()->id(),
            'customer_name' => $this->name,
            'customer_email' => $this->email,
            'customer_phone' => $this->phone,
            'shipping_address' => ['address' => $this->address, 'county' => $this->county],
            'subtotal' => $subtotal,
            'shipping_cost' => $shippingCost,
            'total' => $total,
            'currency' => 'KES',
            'status' => 'pending',
            'installation_requested' => $this->installationRequested,
            'installation_notes' => $this->installationNotes ?: null,
        ]);

        foreach ($cartModel->items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'product_name' => $item->product->name,
                'product_sku' => $item->product->sku,
                'unit_price' => $item->unit_price,
                'quantity' => $item->quantity,
                'subtotal' => $item->subtotal(),
            ]);
        }

        // Save address to user profile
        if (auth()->check()) {
            auth()->user()->update([
                'shipping_address' => ['address' => $this->address, 'county' => $this->county],
            ]);
        }

        $ipnId = Cache::remember('pesapal_ipn_id', now()->addDays(30), fn () => $pesaPal->registerIpnUrl());

        $result = $pesaPal->submitOrder($order, $ipnId);

        $cart->clear();

        $this->js("dataLayer.push({ecommerce:null}); dataLayer.push({event:'add_payment_info', ecommerce:{currency:'KES', value:{$total}}});");
        $this->redirect($result['redirect_url']);
    }

    public function render(CartService $cart)
    {
        return view('livewire.checkout-form', [
            'cartItems' => $cart->getCart()->load(['items.product'])->items,
            'total' => $cart->total(),
        ]);
    }
}

<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\StockAlert;
use Livewire\Component;

class StockAlertForm extends Component
{
    public Product $product;
    public string $email = '';
    public string $name = '';
    public bool $submitted = false;

    public function mount(Product $product): void
    {
        $this->product = $product;

        if (auth()->check()) {
            $this->name  = auth()->user()->name;
            $this->email = auth()->user()->email;
        }
    }

    public function subscribe(): void
    {
        $this->validate([
            'email' => ['required', 'email', 'max:150'],
            'name'  => ['nullable', 'string', 'max:100'],
        ]);

        StockAlert::firstOrCreate(
            ['product_id' => $this->product->id, 'email' => $this->email],
            ['name' => $this->name ?: null]
        );

        $this->submitted = true;
    }

    public function render()
    {
        return view('livewire.stock-alert-form');
    }
}

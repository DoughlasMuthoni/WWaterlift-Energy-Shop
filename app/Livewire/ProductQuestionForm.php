<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\ProductQuestion;
use Livewire\Component;

class ProductQuestionForm extends Component
{
    public Product $product;
    public string $name = '';
    public string $email = '';
    public string $question = '';
    public bool $submitted = false;

    public function mount(Product $product): void
    {
        $this->product = $product;

        if (auth()->check()) {
            $this->name  = auth()->user()->name;
            $this->email = auth()->user()->email;
        }
    }

    public function submit(): void
    {
        $this->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:150'],
            'question' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        ProductQuestion::create([
            'product_id'    => $this->product->id,
            'customer_name' => $this->name,
            'customer_email'=> $this->email,
            'question'      => $this->question,
        ]);

        $this->reset('question');
        $this->submitted = true;
    }

    public function render()
    {
        return view('livewire.product-question-form');
    }
}

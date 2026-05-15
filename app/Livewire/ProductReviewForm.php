<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\ProductReview;
use Livewire\Component;

class ProductReviewForm extends Component
{
    public Product $product;

    public int $rating = 5;
    public string $title = '';
    public string $body = '';
    public string $reviewer_name = '';
    public string $reviewer_email = '';
    public bool $submitted = false;

    public function mount(Product $product): void
    {
        $this->product = $product;

        if (auth()->check()) {
            $this->reviewer_name  = auth()->user()->name;
            $this->reviewer_email = auth()->user()->email;
        }
    }

    protected function rules(): array
    {
        return [
            'rating'         => ['required', 'integer', 'min:1', 'max:5'],
            'title'          => ['nullable', 'string', 'max:120'],
            'body'           => ['required', 'string', 'min:10', 'max:2000'],
            'reviewer_name'  => ['required', 'string', 'max:80'],
            'reviewer_email' => ['required', 'email', 'max:120'],
        ];
    }

    public function submit(): void
    {
        $validated = $this->validate();

        ProductReview::create([
            ...$validated,
            'product_id' => $this->product->id,
            'user_id'    => auth()->id(),
            'is_approved' => false,
        ]);

        $this->submitted = true;
    }

    public function render()
    {
        return view('livewire.product-review-form');
    }
}

<?php

namespace App\Livewire;

use App\Models\NewsletterSubscriber;
use Livewire\Component;

class NewsletterForm extends Component
{
    public string $email = '';
    public bool $submitted = false;

    public function subscribe(): void
    {
        $this->validate(['email' => ['required', 'email', 'max:150']]);

        NewsletterSubscriber::firstOrCreate(
            ['email' => $this->email],
            ['subscribed_at' => now()]
        );

        $this->submitted = true;
        $this->email = '';
    }

    public function render()
    {
        return view('livewire.newsletter-form');
    }
}

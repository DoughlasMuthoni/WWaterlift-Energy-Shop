<?php

namespace App\Mail;

use App\Models\Product;
use App\Models\StockAlert;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StockAlertNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Product $product,
        public StockAlert $alert,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->product->name . ' is back in stock — Waterlift Energy',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.stock-alert',
        );
    }
}

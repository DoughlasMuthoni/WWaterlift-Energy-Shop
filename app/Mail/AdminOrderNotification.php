<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminOrderNotification extends Mailable
{
use SerializesModels;

public function __construct(public Order $order) {}

public function envelope(): Envelope
{
return new Envelope(
    subject: 'New Order ' . $this->order->reference . ' — KES ' . number_format($this->order->total, 0),
);
}

public function content(): Content
{
return new Content(
    view: 'emails.admin-order-notification',
);
}
}

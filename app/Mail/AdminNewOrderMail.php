<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminNewOrderMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order) {}

    public function envelope(): Envelope
    {
        $amount = number_format($this->order->total, 2);
        return new Envelope(
            subject: "🔔 New Order Received: #{$this->order->order_number} (₹{$amount})",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.orders.admin_notification',
            with: ['order' => $this->order],
        );
    }
}


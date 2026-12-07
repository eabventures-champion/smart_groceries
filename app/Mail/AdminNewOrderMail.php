<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminNewOrderMail extends Mailable
{
    use Queueable, SerializesModels;

    public Order $order;
    public float $subtotal;
    public float $deliveryFee;

    /**
     * Create a new message instance.
     */
    public function __construct(Order $order, ?float $subtotal = null, ?float $deliveryFee = null)
    {
        $order->loadMissing(['orderItems.product', 'region', 'district', 'city', 'user']);
        $this->order = $order;

        $computedSubtotal = (float) $order->orderItems->sum(
            fn ($item) => (float) $item->price * (int) $item->qty
        );

        $this->subtotal = $subtotal !== null ? round($subtotal, 2) : round($computedSubtotal, 2);
        $this->deliveryFee = $deliveryFee !== null
            ? round($deliveryFee, 2)
            : max(0.0, round((float) $order->amount - $this->subtotal, 2));
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(
                config('mail.from.address') ?: 'payment@smartgroceries.org',
                config('mail.from.name') ?: 'Smart Groceries'
            ),
            subject: 'New Order Alert: #' . $this->order->invoice_no . ' (GH¢ ' . number_format((float) $this->order->amount, 2) . ')',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mail.admin_new_order',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}

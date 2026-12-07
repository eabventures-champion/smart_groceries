<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderMail extends Mailable
{
    use Queueable, SerializesModels;

    public array $data = [];
    public ?Order $order = null;
    public float $subtotal = 0.0;
    public float $deliveryFee = 0.0;

    /**
     * Create a new message instance.
     */
    public function __construct(array|Order $data, ?Order $order = null, ?float $subtotal = null, ?float $deliveryFee = null)
    {
        if ($data instanceof Order) {
            $this->order = $data;
            $this->data = [
                'invoice_no' => $data->invoice_no,
                'amount' => $data->amount,
                'name' => $data->name,
                'email' => $data->email,
            ];
        } else {
            $this->data = $data;
            $this->order = $order;
        }

        if ($this->order) {
            $this->order->loadMissing(['orderItems.product', 'region', 'district', 'city', 'user']);
            $computedSubtotal = (float) $this->order->orderItems->sum(
                fn ($item) => (float) $item->price * (int) $item->qty
            );
            $this->subtotal = $subtotal !== null ? round($subtotal, 2) : round($computedSubtotal, 2);
            $this->deliveryFee = $deliveryFee !== null
                ? round($deliveryFee, 2)
                : max(0.0, round((float) $this->order->amount - $this->subtotal, 2));
        } else {
            $this->subtotal = $subtotal !== null ? round($subtotal, 2) : round((float) ($this->data['amount'] ?? 0), 2);
            $this->deliveryFee = $deliveryFee !== null ? round($deliveryFee, 2) : 0.0;
        }
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $invoiceNo = $this->order?->invoice_no ?? ($this->data['invoice_no'] ?? '');

        return new Envelope(
            from: new Address(
                config('mail.from.address') ?: 'payment@smartgroceries.org',
                config('mail.from.name') ?: 'Smart Groceries'
            ),
            subject: 'Order Confirmation - #' . $invoiceNo . ' | Smart Groceries',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mail.order_mail',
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

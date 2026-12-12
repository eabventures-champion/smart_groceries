<?php

namespace App\Mail;

use App\Models\BulkRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminNewBulkQuoteMail extends Mailable
{
    use Queueable, SerializesModels;

    public BulkRequest $bulkRequest;

    public function __construct(BulkRequest $bulkRequest)
    {
        $bulkRequest->loadMissing('items');
        $this->bulkRequest = $bulkRequest;
    }

    public function envelope(): Envelope
    {
        $who = $this->bulkRequest->organisation_name ?: $this->bulkRequest->customer_name;

        return new Envelope(
            from: new Address(
                config('mail.from.address') ?: 'payment@smartgroceries.org',
                config('mail.from.name') ?: 'Smart Groceries'
            ),
            subject: 'New Bulk Quote Request: ' . $this->bulkRequest->quote_no . ' (' . $who . ')',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.admin_new_bulk_quote',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}

<?php

namespace App\Mail;

use App\Models\BulkRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BulkQuoteSubmittedUserMail extends Mailable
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
        return new Envelope(
            from: new Address(
                config('mail.from.address') ?: 'payment@smartgroceries.org',
                config('mail.from.name') ?: 'Smart Groceries'
            ),
            subject: 'Bulk Quote Request Received: ' . $this->bulkRequest->quote_no . ' — Smart Groceries',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.bulk_quote_submitted_user',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}

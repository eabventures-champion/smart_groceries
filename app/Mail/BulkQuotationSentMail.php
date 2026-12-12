<?php

namespace App\Mail;

use App\Models\BulkRequest;
use App\Models\BulkSentQuotation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BulkQuotationSentMail extends Mailable
{
    use Queueable, SerializesModels;

    public BulkRequest $bulkRequest;
    public ?BulkSentQuotation $sentQuotation;

    public function __construct(BulkRequest $bulkRequest, ?BulkSentQuotation $sentQuotation = null)
    {
        $bulkRequest->loadMissing('quoteOptions');
        $this->bulkRequest = $bulkRequest;
        $this->sentQuotation = $sentQuotation;
    }

    public function envelope(): Envelope
    {
        $ver = $this->sentQuotation ? (' (v' . $this->sentQuotation->version . ')') : '';

        return new Envelope(
            from: new Address(
                config('mail.from.address') ?: 'payment@smartgroceries.org',
                config('mail.from.name') ?: 'Smart Groceries'
            ),
            subject: 'Your SG Bulk Quotation ' . $this->bulkRequest->quote_no . $ver . ' Is Ready',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.bulk_quotation_sent',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}

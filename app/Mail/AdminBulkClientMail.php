<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminBulkClientMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $emailSubject;
    public string $messageBody;
    public string $recipientName;
    public ?string $ctaText;
    public ?string $ctaUrl;
    public ?string $imagePath;
    public ?string $imageName;

    /**
     * Create a new message instance.
     */
    public function __construct(
        string $emailSubject,
        string $messageBody,
        string $recipientName = 'Valued Customer',
        ?string $ctaText = null,
        ?string $ctaUrl = null,
        ?string $imagePath = null,
        ?string $imageName = null
    ) {
        $this->emailSubject = $emailSubject;
        $this->messageBody = $messageBody;
        $this->recipientName = $recipientName;
        $this->ctaText = $ctaText;
        $this->ctaUrl = $ctaUrl;
        $this->imagePath = $imagePath;
        $this->imageName = $imageName;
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
            subject: $this->emailSubject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mail.bulk_client_email',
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

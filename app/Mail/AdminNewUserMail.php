<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminNewUserMail extends Mailable
{
    use Queueable, SerializesModels;

    public User $registeredUser;
    public ?User $referrer;

    /**
     * Create a new message instance.
     */
    public function __construct(User $registeredUser, ?User $referrer = null)
    {
        $this->registeredUser = $registeredUser;
        $this->referrer = $referrer;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $identity = ucfirst((string) ($this->registeredUser->status_identity ?: 'Customer'));

        return new Envelope(
            from: new Address(
                config('mail.from.address') ?: 'info@smartgroceries.org',
                config('mail.from.name') ?: 'Smart Groceries'
            ),
            subject: 'New Account Created: ' . $this->registeredUser->name . ' (' . $identity . ')',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mail.admin_new_user',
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

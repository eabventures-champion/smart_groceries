<?php

namespace App\Mail;

use App\Models\BulkRequest;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AdminBulkPaymentArrangedMail extends Mailable
{
    use Queueable, SerializesModels;

    public BulkRequest $bulkRequest;

    public function __construct(BulkRequest $bulkRequest)
    {
        $bulkRequest->loadMissing(['quoteOptions', 'items']);
        $this->bulkRequest = $bulkRequest;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(
                config('mail.from.address') ?: 'payment@smartgroceries.org',
                config('mail.from.name') ?: 'Smart Groceries'
            ),
            subject: 'Bulk Payment Arrangement: ' . $this->bulkRequest->quote_no . ' (GH¢ ' . number_format((float) ($this->bulkRequest->quoted_total ?? 0), 2) . ')',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.admin_bulk_payment_arranged',
        );
    }

    public function attachments(): array
    {
        return [];
    }

    public static function dispatchToAdmins(BulkRequest $bulkRequest): void
    {
        $alertAdmins = User::orderAlertAdmins();
        if ($alertAdmins->isEmpty()) {
            $alertAdmins = User::where('role', 'admin')
                ->whereNotNull('email')
                ->where('email', '!=', '')
                ->get()
                ->unique(fn (User $u) => strtolower(trim((string) $u->email)))
                ->values();
        }

        foreach ($alertAdmins as $alertAdmin) {
            try {
                Mail::to($alertAdmin->email)->send(new static($bulkRequest));
            } catch (\Throwable $e) {
                Log::error('Failed to send admin bulk payment-arranged email: ' . $e->getMessage(), [
                    'quote_no' => $bulkRequest->quote_no,
                    'admin_email' => $alertAdmin->email,
                ]);
            }
        }
    }
}

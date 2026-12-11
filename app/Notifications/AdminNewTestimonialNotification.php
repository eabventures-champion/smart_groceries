<?php

namespace App\Notifications;

use App\Models\OrderTestimonial;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class AdminNewTestimonialNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        protected OrderTestimonial $testimonial,
        protected ?string $invoiceNo = null
    ) {
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via($notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray($notifiable): array
    {
        $invoice = $this->invoiceNo ?: optional($this->testimonial->order)->invoice_no;

        return [
            'testimonial_id' => $this->testimonial->id,
            'rating' => (int) $this->testimonial->rating,
            'invoice_no' => $invoice,
            'message' => 'New Student Feedback (' . $this->testimonial->rating . '/5 ★) from '
                . $this->testimonial->display_name
                . ($invoice ? ' (Order #' . $invoice . ')' : '')
                . ': "' . Str::limit(trim((string) $this->testimonial->comment), 70) . '"',
        ];
    }
}

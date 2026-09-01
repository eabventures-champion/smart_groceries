<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AdminNewComplaintNotification extends Notification
{
    use Queueable;

    protected $complaint;

    /**
     * Create a new notification instance.
     */
    public function __construct($complaint)
    {
        $this->complaint = $complaint;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable): array
    {
        $typeLabel = ucfirst($this->complaint->type ?? 'complaint');
        $userName = $this->complaint->user ? $this->complaint->user->name : 'A user';

        return [
            'complaint_id' => $this->complaint->id,
            'type' => $this->complaint->type,
            'subject' => $this->complaint->subject,
            'message' => "New {$typeLabel} from {$userName}: \"{$this->complaint->subject}\"",
        ];
    }
}

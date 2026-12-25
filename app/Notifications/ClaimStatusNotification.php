<?php

namespace App\Notifications;

use App\Models\Claim;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ClaimStatusNotification extends Notification
{
    use Queueable;

    public function __construct(public Claim $claim)
    {
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        return [
            'claim_id' => $this->claim->id,
            'item_id' => $this->claim->item_id,
            'status' => $this->claim->status,
            'message' => match ($this->claim->status) {
                'approved' => 'Your claim has been approved.',
                'rejected' => 'Your claim has been rejected.',
                default => 'Your claim status has been updated.',
            },
        ];
    }
}
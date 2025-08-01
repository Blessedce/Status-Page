<?php

namespace App\Notifications;

use App\Models\NotificationEmail;
use Illuminate\Notifications\Notifiable;

class EmailNotifier
{
    use Notifiable;

    public function routeNotificationForMail($notification)
    {
        return NotificationEmail::where('is_active', true)->pluck('email')->toArray();
    }
}

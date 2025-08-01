<?php

namespace App\Notifications;

use App\Models\NotificationEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class ResourceDeleted extends Notification
{
    use Queueable;

    protected $resourceName;

    public function __construct($resourceName)
    {
        $this->resourceName = $resourceName;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('Resource Deleted: ' . $this->resourceName)
                    ->greeting('Hello!')
                    ->line('A resource has been deleted from the monitoring system.')
                    ->line('**Name:** ' . $this->resourceName)
                    ->line('Thank you for using our monitoring system!');
    }

    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}

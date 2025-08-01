<?php

namespace App\Notifications;

use App\Models\NotificationEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class ResourceStatusChanged extends Notification
{
    use Queueable;

    protected $resource;
    protected $newStatus;

    public function __construct($resource, $newStatus)
    {
        $this->resource = $resource;
        $this->newStatus = $newStatus;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('Resource Status Changed: ' . $this->resource->name)
                    ->greeting('Hello!')
                    ->line('The status of a resource has changed in the monitoring system.')
                    ->line('**Name:** ' . $this->resource->name)
                    ->line('**New Status:** ' . ucfirst($this->newStatus))
                    ->line('**URL/Address:** ' . $this->resource->url_or_address)
                    ->action('View Resource', route('resources.show', $this->resource))
                    ->line('Thank you for using our monitoring system!');
    }

    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}

<?php

namespace App\Notifications;

use App\Models\NotificationEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class ResourceCreated extends Notification
{
    use Queueable;

    protected $resource;

    public function __construct($resource)
    {
        $this->resource = $resource;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('New Resource Created: ' . $this->resource->name)
                    ->greeting('Hello!')
                    ->line('A new resource has been created in the monitoring system.')
                    ->line('**Name:** ' . $this->resource->name)
                    ->line('**Type:** ' . $this->resource->resourceType->name)
                    ->line('**URL/Address:** ' . $this->resource->url_or_address)
                    ->line('**Description:** ' . ($this->resource->description ?? 'N/A'))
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

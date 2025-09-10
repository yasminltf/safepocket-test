<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Notifications\Channels\FirebaseChannel;

class PushNotification extends Notification
{
    use Queueable;

    public $title;
    public $message;
    public $extraData;

    /**
     * Create a new notification instance.
     */
    public function __construct($title, $message, $extraData = [])
    {
        $this->title = $title;
        $this->message = $message;
        $this->extraData = $extraData;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return [FirebaseChannel::class];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toFirebase($notifiable)
    {
        return [
            'title' => $this->title,
            'body'  => $this->message,
            'data'  => $this->extraData,
        ];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}

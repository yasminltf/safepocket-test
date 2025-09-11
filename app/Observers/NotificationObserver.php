<?php

namespace App\Observers;


use App\Jobs\FcmNotificationJob;
use App\Models\Notification;
use App\Models\User;
use App\Notifications\PushNotification;

class NotificationObserver
{

    /**
     * Handle the Notification "created" event.
     */
    public function created(Notification $notification): void
    {

        FcmNotificationJob::dispatch(
            $notification->user_id,
            $notification->title,
            $notification->message,
            [
                'link' => $notification->target_link ?? null,
            ]
        );
    }

}

<?php

namespace App\Observers;


use App\Jobs\FcmNotificationJob;
use App\Models\Notification;
use App\Models\User;
use App\Notifications\PushNotification;
use Illuminate\Support\Facades\Log;

class NotificationObserver
{

    /**
     * Handle the Notification "created" event.
     */
    public function created(Notification $notification): void
    {

        Log::info("dispatch fcm notification for :" . json_encode($notification));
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

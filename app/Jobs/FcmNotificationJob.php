<?php

namespace App\Jobs;

use App\Models\User;
use App\Notifications\PushNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class FcmNotificationJob implements ShouldQueue
{
    use Queueable;

    protected $user_id;
    protected $title;
    protected $message;
    protected $data;

    /**
     * Create a new job instance.
     */
    public function __construct($user_id, string $title, string $message, array $data = [])
    {
        $this->user_id = $user_id;
        $this->title   = $title;
        $this->message = $message;
        $this->data    = $data;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {

        $user = User::find($this->user_id);

        $user->notify(new PushNotification(
            $this->title,
            $this->message,
            $this->data
        ));
    }
}

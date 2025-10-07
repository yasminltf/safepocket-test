<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SocialLoginNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public User $user,
        public string $provider,
        public bool $isFirstLogin = true
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        // Set locale based on user's language preference
        $userLocale = $this->user->locale ?? 'en';
        if (in_array($userLocale, ['en', 'et', 'ru', 'lv', 'lt'])) {
            app()->setLocale($userLocale);
        }

        $providerName = ucfirst($this->provider);
        return new Envelope(
            subject: "Login to SafePocket via {$providerName} Account",
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        // Set locale based on user's language preference
        $userLocale = $this->user->locale ?? 'en';
        if (in_array($userLocale, ['en', 'et', 'ru', 'lv', 'lt'])) {
            app()->setLocale($userLocale);
        }

        return new Content(
            view: 'emails.social-login-notification',
            with: [
                'user' => $this->user,
                'provider' => $this->provider,
                'providerName' => ucfirst($this->provider),
                'isFirstLogin' => $this->isFirstLogin,
                'loginTime' => now()->format('F j, Y \a\t g:i A'),
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}

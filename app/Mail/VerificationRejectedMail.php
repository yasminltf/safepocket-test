<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\User;
use App\Models\UserVerification;

class VerificationRejectedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $verification;
    public $rejectionReason;
    public $locale;

    /**
     * Create a new message instance.
     */
    public function __construct(User $user, UserVerification $verification, ?string $rejectionReason = null)
    {
        $this->user = $user;
        $this->verification = $verification;
        $this->rejectionReason = $rejectionReason;
        $this->locale = $user->locale;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Verification Rejected - SafePocket',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.verification-rejected',
            with: [
                'user' => $this->user,
                'verification' => $this->verification,
                'rejectionReason' => $this->rejectionReason,
                'locale' => $this->locale,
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


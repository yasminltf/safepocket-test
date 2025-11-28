<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class VerificationSubmittedMail extends Mailable
{
    use Queueable, SerializesModels;

    public User $user;

    public string $verificationMethod;

    public function __construct(User $user, string $verificationMethod)
    {
        $this->user = $user;
        $this->verificationMethod = $verificationMethod;
    }

    public function envelope(): Envelope
    {
        $methodLabel = match ($this->verificationMethod) {
            'passport' => 'Passport',
            'national_id' => 'National ID',
            'driver_license' => 'Driver License',
            default => 'Document',
        };

        return new Envelope(
            subject: "New Verification Submission - {$methodLabel} - {$this->user->name}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.verification-submitted',
            with: [
                'user' => $this->user,
                'verificationMethod' => $this->verificationMethod,
                'submittedAt' => now()->format('Y-m-d H:i:s'),
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}

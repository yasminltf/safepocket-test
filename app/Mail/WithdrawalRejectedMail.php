<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\WalletTransaction;

class WithdrawalRejectedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $withdrawal;
    public $rejectionReason;
    public $locale;

    /**
     * Create a new message instance.
     */
    public function __construct(WalletTransaction $withdrawal, string $rejectionReason)
    {
        $this->withdrawal = $withdrawal;
        $this->rejectionReason = $rejectionReason;
        $this->locale = $withdrawal->user->locale;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Withdrawal Rejected - SafePocket',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.withdrawal-rejected',
            with: [
                'user' => $this->withdrawal->user,
                'withdrawal' => $this->withdrawal,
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
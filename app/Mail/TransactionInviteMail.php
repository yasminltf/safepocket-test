<?php

namespace App\Mail;

use App\Models\Transaction;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TransactionInviteMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Transaction $transaction,
        public string $inviteeEmail,
        public string $inviteUrl
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'You\'re invited to SafePocket - Transaction #' . $this->transaction->reference_code,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.transaction-invite',
            with: [
                'transaction' => $this->transaction,
                'inviteeEmail' => $this->inviteeEmail,
                'inviteUrl' => $this->inviteUrl,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}



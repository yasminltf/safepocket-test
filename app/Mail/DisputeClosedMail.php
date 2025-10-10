<?php

namespace App\Mail;

use App\Models\User;
use App\Models\Dispute;
use App\Models\Transaction;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DisputeClosedMail extends Mailable
{
    use SerializesModels;

    public User $user;
    public Dispute $dispute;
    public Transaction $transaction;
    public User $admin;
    public string $reason;
    public $locale;

    /**
     * Create a new message instance.
     */
    public function __construct(User $user, Dispute $dispute, Transaction $transaction, User $admin, string $reason)
    {
        $this->user = $user;
        $this->dispute = $dispute;
        $this->transaction = $transaction;
        $this->admin = $admin;
        $this->reason = $reason;
        $this->locale = $user->locale;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Dispute Closed - Transaction #' . $this->transaction->reference_code . ' - SafePocket',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.dispute-closed',
            with: [
                'user' => $this->user,
                'dispute' => $this->dispute,
                'transaction' => $this->transaction,
                'admin' => $this->admin,
                'reason' => $this->reason,
                'disputeUrl' => route('dispute.show', $this->transaction->id),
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

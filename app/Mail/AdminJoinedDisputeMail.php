<?php

namespace App\Mail;

use App\Models\User;
use App\Models\Dispute;
use App\Models\Transaction;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminJoinedDisputeMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public User $user;
    public Dispute $dispute;
    public Transaction $transaction;
    public User $admin;

    /**
     * Create a new message instance.
     */
    public function __construct(User $user, Dispute $dispute, Transaction $transaction, User $admin)
    {
        $this->user = $user;
        $this->dispute = $dispute;
        $this->transaction = $transaction;
        $this->admin = $admin;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Admin Has Joined Your Dispute - SafePocket Support',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.admin-joined-dispute',
            with: [
                'user' => $this->user,
                'dispute' => $this->dispute,
                'transaction' => $this->transaction,
                'admin' => $this->admin,
                'disputeUrl' => route('dispute.show', $this->transaction->id),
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

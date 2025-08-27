<?php

namespace App\Mail;


use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Transaction;
use App\Models\User;

class TransactionCompletedByAdminMail extends Mailable
{
    use SerializesModels;

    public $transaction;
    public $seller;
    public $admin;
    public $payoutAmount;
    public $adminNotes;

    /**
     * Create a new message instance.
     */
    public function __construct(Transaction $transaction, User $seller, User $admin, float $payoutAmount, ?string $adminNotes = null)
    {
        $this->transaction = $transaction;
        $this->seller = $seller;
        $this->admin = $admin;
        $this->payoutAmount = $payoutAmount;
        $this->adminNotes = $adminNotes;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Transaction Completed - SafePocket Transaction #' . $this->transaction->reference_code,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.transaction-completed-by-admin',
            with: [
                'transaction' => $this->transaction,
                'seller' => $this->seller,
                'admin' => $this->admin,
                'payoutAmount' => $this->payoutAmount,
                'adminNotes' => $this->adminNotes,
            ]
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

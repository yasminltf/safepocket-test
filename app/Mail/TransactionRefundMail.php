<?php

namespace App\Mail;


use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Transaction;
use App\Models\User;

class TransactionRefundMail extends Mailable
{
    use SerializesModels;

    public $transaction;
    public $buyer;
    public $admin;
    public $refundAmount;
    public $refundReason;

    /**
     * Create a new message instance.
     */
    public function __construct(Transaction $transaction, User $buyer, User $admin, float $refundAmount, string $refundReason)
    {
        $this->transaction = $transaction;
        $this->buyer = $buyer;
        $this->admin = $admin;
        $this->refundAmount = $refundAmount;
        $this->refundReason = $refundReason;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Refund Processed - SafePocket Transaction #' . $this->transaction->reference_code,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.transaction-refund',
            with: [
                'transaction' => $this->transaction,
                'buyer' => $this->buyer,
                'admin' => $this->admin,
                'refundAmount' => $this->refundAmount,
                'refundReason' => $this->refundReason,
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

<?php

namespace App\Mail;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SellerPaymentNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $transaction;
    public $buyer;
    public $seller;
    public $paymentBreakdown;
    public $locale;

    /**
     * Create a new message instance.
     */
    public function __construct(Transaction $transaction, User $buyer, User $seller, array $paymentBreakdown = [])
    {
        $this->transaction = $transaction;
        $this->buyer = $buyer;
        $this->seller = $seller;
        $this->paymentBreakdown = $paymentBreakdown;
        $this->locale = $seller->locale;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Payment Received - Please Ship Your Product',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.seller-payment-notification',
            with: [
                'transaction' => $this->transaction,
                'buyer' => $this->buyer,
                'seller' => $this->seller,
                'paymentBreakdown' => $this->paymentBreakdown,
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
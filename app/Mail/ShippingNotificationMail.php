<?php

namespace App\Mail;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class ShippingNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $locale;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public Transaction $transaction,
        public User $buyer,
        public User $seller
    ) {
        $this->locale = $buyer->locale;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your item has been shipped! - Transaction #' . $this->transaction->reference_code,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.shipping-notification',
            with: [
                'transaction' => $this->transaction,
                'buyer' => $this->buyer,
                'seller' => $this->seller,
                'shipping' => $this->transaction->shipping,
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
        $attachments = [];
        
        // Attach shipping receipt if it exists
        if ($this->transaction->shipping && $this->transaction->shipping->receipt_path) {
            $receiptPath = $this->transaction->shipping->receipt_path;
            
            // Check if file exists in storage
            if (Storage::disk('public')->exists($receiptPath)) {
                $attachments[] = Attachment::fromStorageDisk('public', $receiptPath)
                    ->as('shipping-receipt-' . $this->transaction->reference_code . '.' . pathinfo($receiptPath, PATHINFO_EXTENSION))
                    ->withMime('image/' . pathinfo($receiptPath, PATHINFO_EXTENSION));
            }
        }
        
        return $attachments;
    }
} 
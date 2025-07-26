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

class TransactionNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public Transaction $transaction,
        public User $recipient,
        public User $creator,
        public string $notificationType
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = match($this->notificationType) {
            'buy_request' => 'New Buy Request - Please Confirm - Transaction #' . $this->transaction->reference_code,
            'sell_request' => 'New Sell Request - Please Confirm - Transaction #' . $this->transaction->reference_code,
            'public_join' => 'Someone Joined Your Public Transaction #' . $this->transaction->reference_code,
            default => 'New Transaction Request - Please Confirm - #' . $this->transaction->reference_code
        };

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        // Parse description and files from product description
        $description = '';
        $files = [];
        
        if ($this->transaction->product->description) {
            $productDescription = $this->transaction->product->description;
            
            // Check if there are files in the description
            if (preg_match('/Files: (\[.*\])/', $productDescription, $matches)) {
                try {
                    $files = json_decode($matches[1], true) ?? [];
                    $description = trim(preg_replace('/\s*Files: (\[.*\])/', '', $productDescription));
                } catch (\Exception $e) {
                    $description = $productDescription;
                    $files = [];
                }
            } else {
                $description = $productDescription;
            }
        }
        
        return new Content(
            view: 'emails.transaction-notification',
            with: [
                'transaction' => $this->transaction,
                'recipient' => $this->recipient,
                'creator' => $this->creator,
                'notificationType' => $this->notificationType,
                'description' => $description,
                'files' => $files,
                'lang' => [
                    'transactionDescription' => 'Transaction Description',
                    'attachedFiles' => 'Attached Files',
                    'fileSize' => 'KB'
                ],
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

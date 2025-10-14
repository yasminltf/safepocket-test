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

class TransactionNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $locale;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public Transaction $transaction,
        public User $recipient,
        public User $creator,
        public string $notificationType
    ) {
        $this->locale = $recipient->locale;
    }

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
                'locale' => $this->locale,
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
        $attachments = [];
        
        // Parse files from product description
        if ($this->transaction->product->description) {
            $productDescription = $this->transaction->product->description;
            
            if (preg_match('/Files: (\[.*\])/', $productDescription, $matches)) {
                try {
                    $files = json_decode($matches[1], true) ?? [];
                    
                    foreach ($files as $file) {
                        $filePath = $file['path'];
                        $fileName = $file['name'];
                        
                        // Check if file exists in storage - determine disk based on path
                        $disk = $this->getDiskForPath($filePath);
                        if (Storage::disk($disk)->exists($filePath)) {
                            // Create regular attachment for all files
                            $attachments[] = Attachment::fromStorageDisk($disk, $filePath)
                                ->as($fileName)
                                ->withMime($file['mime_type'] ?? 'application/octet-stream');
                        }
                    }
                } catch (\Exception $e) {
                    // Log error but don't fail the email
                    \Log::error('Error processing file attachments for email', [
                        'transaction_id' => $this->transaction->id,
                        'error' => $e->getMessage()
                    ]);
                }
            }
        }
        
        return $attachments;
    }

    /**
     * Determine the appropriate storage disk based on file path
     */
    private function getDiskForPath($path)
    {
        if (str_starts_with($path, 'transaction-files/') || 
            str_starts_with($path, 'chat-files/') || 
            str_starts_with($path, 'delivery-images/')) {
            return 'hetzner';
        }
        
        if (str_starts_with($path, 'shipping-receipts/')) {
            return 'hetzner';
        }
        
        // Default to local private disk for other files
        return 'private';
    }
}

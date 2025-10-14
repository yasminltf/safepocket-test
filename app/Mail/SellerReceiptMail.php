<?php

namespace App\Mail;

use App\Models\TransactionReceipt;
use App\Services\InvoicePdfService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class SellerReceiptMail extends Mailable
{
    use Queueable, SerializesModels;

    public $locale;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public TransactionReceipt $receipt
    ) {
        $this->locale = $receipt->user->locale;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Payment Received Receipt - ' . $this->receipt->receipt_number,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.seller-receipt',
            with: [
                'receipt' => $this->receipt,
                'user' => $this->receipt->user,
                'transaction' => $this->receipt->transaction,
                'walletTransaction' => $this->receipt->walletTransaction,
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
        
        // Generate and attach PDF
        try {
            $pdfPath = InvoicePdfService::generateTransactionReceiptPdf($this->receipt);
            
            if ($pdfPath && Storage::exists($pdfPath)) {
                $attachments[] = Attachment::fromStorage($pdfPath)
                    ->as('payment-received-receipt-' . $this->receipt->receipt_number . '.pdf')
                    ->withMime('application/pdf');
            }
        } catch (\Exception $e) {
            \Log::error('Failed to generate PDF for seller receipt: ' . $e->getMessage(), [
                'receipt_id' => $this->receipt->id,
                'receipt_number' => $this->receipt->receipt_number,
            ]);
        }
        
        return $attachments;
    }
}

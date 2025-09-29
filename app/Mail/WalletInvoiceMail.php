<?php

namespace App\Mail;

use App\Models\WalletInvoice;
use App\Services\InvoicePdfService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class WalletInvoiceMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public WalletInvoice $invoice
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Wallet Deposit Invoice - ' . $this->invoice->invoice_number,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        // Get all active bank accounts
        $bankAccounts = \App\Models\CompanyBankAccount::where('is_active', true)->get();
        
        return new Content(
            view: 'emails.wallet-invoice',
            with: [
                'invoice' => $this->invoice,
                'user' => $this->invoice->user,
                'bankAccounts' => $bankAccounts,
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
            $pdfPath = InvoicePdfService::generateWalletInvoicePdf($this->invoice);
            
            if ($pdfPath && Storage::exists($pdfPath)) {
                $attachments[] = Attachment::fromStorage($pdfPath)
                    ->as('wallet-invoice-' . $this->invoice->invoice_number . '.pdf')
                    ->withMime('application/pdf');
            }
        } catch (\Exception $e) {
            Log::error('Failed to generate PDF for wallet invoice: ' . $e->getMessage(), [
                'invoice_id' => $this->invoice->id,
                'invoice_number' => $this->invoice->invoice_number,
            ]);
        }
        
        return $attachments;
    }
}

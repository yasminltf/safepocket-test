<?php

namespace App\Mail;

use App\Models\TransactionInvoice;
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

class TransactionInvoiceMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public TransactionInvoice $invoice
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Transaction Payment Invoice - ' . $this->invoice->invoice_number,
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
            view: 'emails.transaction-invoice',
            with: [
                'invoice' => $this->invoice,
                'user' => $this->invoice->user,
                'transaction' => $this->invoice->transaction,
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
            $pdfPath = InvoicePdfService::generateTransactionInvoicePdf($this->invoice);
            
            if ($pdfPath && Storage::disk('private')->exists($pdfPath)) {
                $attachments[] = Attachment::fromStorage($pdfPath)
                    ->as('transaction-invoice-' . $this->invoice->invoice_number . '.pdf')
                    ->withMime('application/pdf');
            } else {
                Log::warning('PDF file not found after generation', [
                    'invoice_id' => $this->invoice->id,
                    'invoice_number' => $this->invoice->invoice_number,
                    'pdf_path' => $pdfPath
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Failed to generate PDF for transaction invoice: ' . $e->getMessage(), [
                'invoice_id' => $this->invoice->id,
                'invoice_number' => $this->invoice->invoice_number,
                'trace' => $e->getTraceAsString()
            ]);
        }
        
        return $attachments;
    }
}

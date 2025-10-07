<?php

namespace App\Services;

use App\Models\TransactionInvoice;
use App\Models\WalletInvoice;
use App\Models\TransactionReceipt;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class InvoicePdfService
{
    /**
     * Generate PDF for transaction invoice
     */
    public static function generateTransactionInvoicePdf(TransactionInvoice $invoice): string
    {
        // Ensure relationships are loaded
        $invoice->load(['user', 'transaction.product', 'transaction.seller', 'transaction.buyer', 'transaction.shippingCompany']);
        
        $user = $invoice->user;
        $transaction = $invoice->transaction;
        $companyInfo = company_info();
        $contactInfo = contact_info();
        
        // Set locale based on user's language preference
        $userLocale = $user->locale ?? 'en';
        if (in_array($userLocale, ['en', 'et', 'ru', 'lv', 'lt'])) {
            app()->setLocale($userLocale);
        }
        
        // Get all active bank accounts
        $bankAccounts = \App\Models\CompanyBankAccount::where('is_active', true)->get();
        
        $data = [
            'invoice' => $invoice,
            'user' => $user,
            'transaction' => $transaction,
            'company' => $companyInfo,
            'contact' => $contactInfo,
            'bankAccounts' => $bankAccounts,
            'paymentBreakdown' => $invoice->metadata['payment_breakdown'] ?? null,
        ];

        try {
            $pdf = Pdf::loadView('pdfs.transaction-invoice', $data);
            $pdf->setPaper('A4', 'portrait');
            
            // Generate filename
            $filename = 'transaction-invoice-' . $invoice->invoice_number . '.pdf';
            
            // Save to storage - explicitly use private disk for PDFs
            $path = 'invoices/transaction/' . $filename;
            Storage::disk('private')->put($path, $pdf->output());
            
            return $path;
        } catch (\Exception $e) {
            Log::error('Failed to generate transaction invoice PDF', [
                'invoice_id' => $invoice->id,
                'invoice_number' => $invoice->invoice_number,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * Generate PDF for wallet invoice
     */
    public static function generateWalletInvoicePdf(WalletInvoice $invoice): string
    {
        $user = $invoice->user;
        $companyInfo = company_info();
        $contactInfo = contact_info();
        
        // Set locale based on user's language preference
        $userLocale = $user->locale ?? 'en';
        if (in_array($userLocale, ['en', 'et', 'ru', 'lv', 'lt'])) {
            app()->setLocale($userLocale);
        }
        
        // Get all active bank accounts
        $bankAccounts = \App\Models\CompanyBankAccount::where('is_active', true)->get();
        
        $data = [
            'invoice' => $invoice,
            'user' => $user,
            'company' => $companyInfo,
            'contact' => $contactInfo,
            'bankAccounts' => $bankAccounts,
        ];

        $pdf = Pdf::loadView('pdfs.wallet-invoice', $data);
        $pdf->setPaper('A4', 'portrait');
        
        // Generate filename
        $filename = 'wallet-invoice-' . $invoice->invoice_number . '.pdf';
        
                    // Save to storage - explicitly use private disk for PDFs
            $path = 'invoices/wallet/' . $filename;
            Storage::disk('private')->put($path, $pdf->output());
        
        return $path;
    }

    /**
     * Get PDF file path for an invoice
     */
    public static function getInvoicePdfPath($invoice): ?string
    {
        if ($invoice instanceof TransactionInvoice) {
            $filename = 'transaction-invoice-' . $invoice->invoice_number . '.pdf';
            $path = 'invoices/transaction/' . $filename;
        } elseif ($invoice instanceof WalletInvoice) {
            $filename = 'wallet-invoice-' . $invoice->invoice_number . '.pdf';
            $path = 'invoices/wallet/' . $filename;
        } else {
            return null;
        }

        return Storage::disk('private')->exists($path) ? $path : null;
    }

    /**
     * Delete PDF file for an invoice
     */
    public static function deleteInvoicePdf($invoice): bool
    {
        $path = self::getInvoicePdfPath($invoice);
        if ($path) {
            return Storage::disk('private')->delete($path);
        }
        return false;
    }

    /**
     * Convert number to words
     */
    public static function numberToWords($number): string
    {
        $formatter = new \NumberFormatter('en', \NumberFormatter::SPELLOUT);
        return ucfirst($formatter->format($number));
    }

    /**
     * Format currency amount
     */
    public static function formatCurrency($amount): string
    {
        return '€' . number_format($amount, 2);
    }

    /**
     * Format user ID with offset (5000 + id)
     */
    public static function formatUserId($userId): string
    {
        return $userId ? (5000 + (int) $userId) : 'N/A';
    }

    /**
     * Generate PDF for transaction receipt
     */
    public static function generateTransactionReceiptPdf(TransactionReceipt $receipt): string
    {
        $user = $receipt->user;
        $transaction = $receipt->transaction;
        $walletTransaction = $receipt->walletTransaction;
        $companyInfo = company_info();
        $contactInfo = contact_info();
        
        // Set locale based on user's language preference
        $userLocale = $user->locale ?? 'en';
        if (in_array($userLocale, ['en', 'et', 'ru', 'lv', 'lt'])) {
            app()->setLocale($userLocale);
        }
        
        $data = [
            'receipt' => $receipt,
            'user' => $user,
            'transaction' => $transaction,
            'walletTransaction' => $walletTransaction,
            'company' => $companyInfo,
            'contact' => $contactInfo,
            'paymentBreakdown' => $receipt->metadata['payment_breakdown'] ?? null,
        ];

        $pdf = Pdf::loadView('pdfs.transaction-receipt', $data);
        $pdf->setPaper('A4', 'portrait');
        
        // Generate filename
        $filename = 'transaction-receipt-' . $receipt->receipt_number . '.pdf';
        
                    // Save to storage - explicitly use private disk for PDFs
            $path = 'receipts/transaction/' . $filename;
            Storage::disk('private')->put($path, $pdf->output());
        
        return $path;
    }
} 
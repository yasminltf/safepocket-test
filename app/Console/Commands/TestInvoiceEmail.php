<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\TransactionInvoice;
use App\Models\WalletInvoice;
use App\Models\User;
use App\Mail\TransactionInvoiceMail;
use App\Mail\WalletInvoiceMail;
use Illuminate\Support\Facades\Mail;

class TestInvoiceEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:invoice-email {type=both} {email?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test email sending with PDF invoice attachments';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $type = $this->argument('type');
        $email = $this->argument('email');
        
        $this->info('Testing email sending with PDF invoice attachments...');
        
        if ($type === 'transaction' || $type === 'both') {
            $this->testTransactionInvoiceEmail($email);
        }
        
        if ($type === 'wallet' || $type === 'both') {
            $this->testWalletInvoiceEmail($email);
        }
        
        $this->info('Email testing completed!');
    }
    
    private function testTransactionInvoiceEmail($email = null)
    {
        $this->info('Testing Transaction Invoice Email...');
        
        $invoice = TransactionInvoice::with(['user', 'transaction.product', 'transaction.seller', 'transaction.buyer'])
            ->first();
            
        if (!$invoice) {
            $this->warn('No transaction invoice found. Please create one first.');
            return;
        }
        
        $testEmail = $email ?: $invoice->user->email;
        
        $this->info("Sending transaction invoice email to: {$testEmail}");
        $this->info("Invoice Number: {$invoice->invoice_number}");
        $this->info("Amount: €{$invoice->amount}");
        
        try {
            Mail::to($testEmail)->send(new TransactionInvoiceMail($invoice));
            $this->info('✅ Transaction invoice email sent successfully!');
            
            // Check if PDF was generated
            $pdfPath = \App\Services\InvoicePdfService::getInvoicePdfPath($invoice);
            if ($pdfPath) {
                $this->info("📎 PDF attached: {$pdfPath}");
                $size = \Storage::size($pdfPath);
                $this->info("📄 PDF file size: " . number_format($size) . " bytes");
            } else {
                $this->warn("⚠️ PDF file not found");
            }
            
        } catch (\Exception $e) {
            $this->error("❌ Failed to send transaction invoice email: " . $e->getMessage());
            $this->error("Stack trace: " . $e->getTraceAsString());
        }
    }
    
    private function testWalletInvoiceEmail($email = null)
    {
        $this->info('Testing Wallet Invoice Email...');
        
        $invoice = WalletInvoice::with('user')->first();
        
        if (!$invoice) {
            $this->warn('No wallet invoice found. Please create one first.');
            return;
        }
        
        $testEmail = $email ?: $invoice->user->email;
        
        $this->info("Sending wallet invoice email to: {$testEmail}");
        $this->info("Invoice Number: {$invoice->invoice_number}");
        $this->info("Amount: €{$invoice->amount}");
        
        try {
            Mail::to($testEmail)->send(new WalletInvoiceMail($invoice));
            $this->info('✅ Wallet invoice email sent successfully!');
            
            // Check if PDF was generated
            $pdfPath = \App\Services\InvoicePdfService::getInvoicePdfPath($invoice);
            if ($pdfPath) {
                $this->info("📎 PDF attached: {$pdfPath}");
                $size = \Storage::size($pdfPath);
                $this->info("📄 PDF file size: " . number_format($size) . " bytes");
            } else {
                $this->warn("⚠️ PDF file not found");
            }
            
        } catch (\Exception $e) {
            $this->error("❌ Failed to send wallet invoice email: " . $e->getMessage());
            $this->error("Stack trace: " . $e->getTraceAsString());
        }
    }
}

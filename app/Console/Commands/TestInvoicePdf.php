<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\TransactionInvoice;
use App\Models\WalletInvoice;
use App\Services\InvoicePdfService;

class TestInvoicePdf extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:invoice-pdf {type=both}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test PDF generation for invoices';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $type = $this->argument('type');
        
        $this->info('Testing PDF generation for invoices...');
        
        if ($type === 'transaction' || $type === 'both') {
            $this->testTransactionInvoice();
        }
        
        if ($type === 'wallet' || $type === 'both') {
            $this->testWalletInvoice();
        }
        
        $this->info('PDF generation test completed!');
    }
    
    private function testTransactionInvoice()
    {
        $this->info('Testing Transaction Invoice PDF...');
        
        $invoice = TransactionInvoice::with(['user', 'transaction.product', 'transaction.seller', 'transaction.buyer'])
            ->first();
            
        if (!$invoice) {
            $this->warn('No transaction invoice found. Please create one first.');
            return;
        }
        
        try {
            $pdfPath = InvoicePdfService::generateTransactionInvoicePdf($invoice);
            $this->info("Transaction invoice PDF generated successfully: {$pdfPath}");
            
            // Check if file exists
            if (\Storage::exists($pdfPath)) {
                $size = \Storage::size($pdfPath);
                $this->info("PDF file size: " . number_format($size) . " bytes");
            } else {
                $this->error("PDF file not found at: {$pdfPath}");
            }
        } catch (\Exception $e) {
            $this->error("Failed to generate transaction invoice PDF: " . $e->getMessage());
        }
    }
    
    private function testWalletInvoice()
    {
        $this->info('Testing Wallet Invoice PDF...');
        
        $invoice = WalletInvoice::with('user')->first();
        
        if (!$invoice) {
            $this->warn('No wallet invoice found. Please create one first.');
            return;
        }
        
        try {
            $pdfPath = InvoicePdfService::generateWalletInvoicePdf($invoice);
            $this->info("Wallet invoice PDF generated successfully: {$pdfPath}");
            
            // Check if file exists
            if (\Storage::exists($pdfPath)) {
                $size = \Storage::size($pdfPath);
                $this->info("PDF file size: " . number_format($size) . " bytes");
            } else {
                $this->error("PDF file not found at: {$pdfPath}");
            }
        } catch (\Exception $e) {
            $this->error("Failed to generate wallet invoice PDF: " . $e->getMessage());
        }
    }
}

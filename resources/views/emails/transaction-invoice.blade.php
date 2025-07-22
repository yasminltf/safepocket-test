<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Payment Invoice</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #007bff;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #007bff;
            margin: 0;
            font-size: 2.5em;
        }
        .header h2 {
            color: #666;
            margin: 10px 0 0 0;
            font-size: 1.2em;
            font-weight: normal;
        }
        .content {
            margin-bottom: 30px;
        }
        .invoice-details {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #007bff;
        }
        .invoice-details h3 {
            margin-top: 0;
            color: #007bff;
        }
        .amount {
            font-size: 1.5em;
            font-weight: bold;
            color: #28a745;
            text-align: center;
            padding: 15px;
            background-color: #e8f5e8;
            border-radius: 8px;
            margin: 15px 0;
        }
        .transaction-details {
            background-color: #fff3cd;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
            border-left: 4px solid #ffc107;
        }
        .footer {
            text-align: center;
            font-size: 0.9em;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 20px;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>SafePocket</h1>
            <h2>Transaction Payment Invoice</h2>
        </div>
        
        <div class="content">
            <p>Dear {{ $user->name() }},</p>
            
            <p>Thank you for choosing to pay via invoice for your transaction. Please find your payment invoice details below:</p>
            
            <div class="invoice-details">
                <h3>Invoice Details</h3>
                <p><strong>Invoice Number:</strong> {{ $invoice->invoice_number }}</p>
                <p><strong>Date:</strong> {{ $invoice->created_at->format('Y-m-d H:i:s') }}</p>
                <p><strong>Customer:</strong> {{ $user->name() }}</p>
                <p><strong>Email:</strong> {{ $user->email }}</p>
                
                <div class="amount">
                    Total Amount: €{{ number_format($invoice->amount, 2) }}
                </div>
                
                <p><strong>Description:</strong> Payment for transaction #{{ $transaction->reference_code }}</p>
                <p><strong>Status:</strong> {{ ucfirst($invoice->status) }}</p>
                @if($invoice->expires_at)
                    <p><strong>Expires:</strong> {{ $invoice->expires_at->format('Y-m-d H:i:s') }}</p>
                @endif
            </div>
            
            <div class="transaction-details">
                <h3>Transaction Details</h3>
                <p><strong>Transaction ID:</strong> #{{ $transaction->reference_code }}</p>
                <p><strong>Product:</strong> {{ $transaction->product->title }}</p>
                <p><strong>Seller:</strong> {{ $transaction->seller->name() }}</p>
                <p><strong>Product Price:</strong> €{{ number_format($transaction->product->price, 2) }}</p>
                @if(isset($invoice->metadata['payment_breakdown']))
                    <p><strong>Commission:</strong> €{{ number_format($invoice->metadata['payment_breakdown']['commission'] ?? 0, 2) }}</p>
                    @if(isset($invoice->metadata['payment_breakdown']['shipping_cost']) && $invoice->metadata['payment_breakdown']['shipping_cost'] > 0)
                        <p><strong>Shipping:</strong> €{{ number_format($invoice->metadata['payment_breakdown']['shipping_cost'], 2) }}</p>
                    @endif
                @endif
            </div>
            
            <p>To complete your transaction payment, please transfer the amount of <strong>€{{ number_format($invoice->amount, 2) }}</strong> to our bank account using the invoice number <strong>{{ $invoice->invoice_number }}</strong> as the reference.</p>
            
            <p>Once we receive your payment, the transaction will be automatically processed and the seller will be notified to ship the item.</p>
            
            <p>If you have any questions about this invoice or the transaction, please contact our support team.</p>
            
            <p>Best regards,<br>
            The SafePocket Team</p>
        </div>
        
        <div class="footer">
            <p>This is an automated email. Please do not reply to this email.</p>
            <p>© {{ date('Y') }} SafePocket. All rights reserved.</p>
        </div>
    </div>
</body>
</html> 
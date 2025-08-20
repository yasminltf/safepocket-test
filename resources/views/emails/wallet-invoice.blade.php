<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wallet Deposit Invoice</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #22D15E;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }
        .content {
            background-color: #f9f9f9;
            padding: 30px;
            border-radius: 0 0 8px 8px;
        }
        .invoice-details {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border: 1px solid #ddd;
        }
        .amount {
            font-size: 24px;
            font-weight: bold;
            color: #22D15E;
            text-align: center;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            color: #666;
            font-size: 12px;
        }
        .button {
            display: inline-block;
            background-color: #22D15E;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 6px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <img src="https://safepocket.eu/images/logo.svg" alt="SafePocket Logo" class="logo">
        <h2>Wallet Deposit Invoice</h2>
    </div>
    
    <div class="content">
        <p>Dear {{ $user->name() }},</p>
        
        <p>Thank you for your wallet deposit request. Please find your invoice details below:</p>
        
        <div class="invoice-details">
            <h3>Invoice Details</h3>
            <p><strong>Invoice Number:</strong> {{ $invoice->invoice_number }}</p>
            <p><strong>Date:</strong> {{ $invoice->created_at->format('Y-m-d H:i:s') }}</p>
            <p><strong>Customer:</strong> {{ $user->name() }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            
            <div class="amount">
                Amount: €{{ number_format($invoice->amount, 2) }}
            </div>
            
            <p><strong>Description:</strong> Wallet deposit for SafePocket account</p>
            <p><strong>Status:</strong> {{ ucfirst($invoice->status) }}</p>
            @if($invoice->expires_at)
                <p><strong>Expires:</strong> {{ $invoice->expires_at->format('Y-m-d H:i:s') }}</p>
            @endif
        </div>
        
        <p>To complete your deposit, please transfer the amount of <strong>€{{ number_format($invoice->amount, 2) }}</strong> to our bank account using the invoice number <strong>{{ $invoice->invoice_number }}</strong> as the reference.</p>
        
        <p>Once we receive your payment, your wallet will be automatically credited with the deposit amount.</p>
        
        <p>If you have any questions about this invoice, please contact our support team.</p>
        
        <p>Best regards,<br>
        The SafePocket Team</p>
    </div>
    
    <div class="footer">
        <p>This is an automated email. Please do not reply to this email.</p>
        <p>© {{ date('Y') }} SafePocket. All rights reserved.</p>
    </div>
</body>
</html> 
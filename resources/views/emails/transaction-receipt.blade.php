<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Payment Receipt - SafePocket</title>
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
            text-align: center;
            margin-bottom: 30px;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .logo .safe {
            color: #10b981;
        }
        .content {
            background-color: #f9f9f9;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .receipt-details {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #10b981;
        }
        .amount {
            font-size: 24px;
            font-weight: bold;
            color: #10b981;
            text-align: center;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            font-size: 12px;
            color: #666;
            margin-top: 30px;
        }
        .button {
            display: inline-block;
            background-color: #10b981;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">
            <span class="safe">Safe</span>Pocket
        </div>
    </div>

    <div class="content">
        <h2>Payment Receipt</h2>
        
        <p>Hi {{ $user->name }},</p>
        
        <p>Thank you for your payment! Your transaction has been successfully processed using your SafePocket wallet.</p>
        
        <div class="receipt-details">
            <h3>Receipt Details</h3>
            <p><strong>Receipt Number:</strong> {{ $receipt->receipt_number }}</p>
            <p><strong>Transaction ID:</strong> #{{ $transaction->reference_code }}</p>
            <p><strong>Product:</strong> {{ $transaction->product->title ?? 'N/A' }}</p>
            <p><strong>Payment Method:</strong> SafePocket Wallet</p>
            <p><strong>Date:</strong> {{ $receipt->generated_at->format('F j, Y \a\t g:i A') }}</p>
        </div>

        <div class="amount">
            Total Paid: €{{ number_format($receipt->amount, 2) }}
        </div>

        <p>Your payment has been processed and the seller has been notified. The transaction will now proceed to the shipping phase.</p>
        
        <p>You can view the full receipt details in the attached PDF file.</p>
        
        <div style="text-align: center;">
            <a href="{{ route('transaction.show', $transaction->reference_code) }}" class="button">View Transaction</a>
        </div>
    </div>

    <div class="footer">
        <p>This receipt was sent to {{ $user->email }}</p>
        <p>&copy; {{ date('Y') }} SafePocket. All rights reserved.</p>
    </div>
</body>
</html> 
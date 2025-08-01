<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Withdrawal Request Submitted</title>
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
            border-bottom: 2px solid #ffc107;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #ffc107;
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
        .withdrawal-details {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #ffc107;
        }
        .withdrawal-details h3 {
            margin-top: 0;
            color: #ffc107;
        }
        .amount {
            font-size: 1.5em;
            font-weight: bold;
            color: #ffc107;
            text-align: center;
            padding: 15px;
            background-color: #fff8e1;
            border-radius: 8px;
            margin: 15px 0;
        }
        .bank-details {
            background-color: #e3f2fd;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #2196f3;
        }
        .bank-details h3 {
            margin-top: 0;
            color: #2196f3;
        }
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
            font-weight: bold;
            margin: 15px 0;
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
            <h2>Withdrawal Request Submitted</h2>
        </div>
        
        <div class="content">
            <p>Dear {{ $user->name() }},</p>
            
            <p>Your withdrawal request has been successfully submitted and is now under review.</p>
            
            <div class="status-pending">
                Status: Pending Review
            </div>
            
            <div class="withdrawal-details">
                <h3>Withdrawal Details</h3>
                <div class="amount">
                    Amount: €{{ number_format($withdrawal->amount, 2) }}
                </div>
                <p><strong>Request Date:</strong> {{ $withdrawal->created_at->format('Y-m-d H:i:s') }}</p>
                <p><strong>Transaction ID:</strong> #{{ $withdrawal->id }}</p>
                @if(isset($withdrawal->metadata['net_amount']))
                    <p><strong>Net Amount:</strong> €{{ number_format($withdrawal->metadata['net_amount'], 2) }}</p>
                @endif
                @if(isset($withdrawal->metadata['fee']) && $withdrawal->metadata['fee'] > 0)
                    <p><strong>Fee:</strong> €{{ number_format($withdrawal->metadata['fee'], 2) }}</p>
                @endif
            </div>
            
            <div class="bank-details">
                <h3>Bank Transfer Details</h3>
                <p><strong>Bank:</strong> {{ $withdrawal->metadata['bank_name'] ?? 'N/A' }}</p>
                <p><strong>IBAN:</strong> {{ $withdrawal->metadata['iban'] ?? 'N/A' }}</p>
                <p><strong>Account Holder:</strong> {{ $withdrawal->metadata['full_name'] ?? 'N/A' }}</p>
            </div>
            
            <p><strong>What happens next?</strong></p>
            <ul>
                <li>Our team will review your withdrawal request</li>
                <li>You will receive an email notification once the review is complete</li>
                <li>If approved, funds will be transferred to your bank account within 1-3 business days</li>
                <li>If rejected, the amount will be refunded to your wallet</li>
            </ul>
            
            <p>You can track the status of your withdrawal in your wallet dashboard.</p>
            
            <p>If you have any questions about this withdrawal request, please contact our support team.</p>
            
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
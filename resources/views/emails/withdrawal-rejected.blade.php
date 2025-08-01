<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Withdrawal Rejected</title>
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
            border-bottom: 2px solid #dc3545;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #dc3545;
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
            border-left: 4px solid #dc3545;
        }
        .withdrawal-details h3 {
            margin-top: 0;
            color: #dc3545;
        }
        .amount {
            font-size: 1.5em;
            font-weight: bold;
            color: #dc3545;
            text-align: center;
            padding: 15px;
            background-color: #f8d7da;
            border-radius: 8px;
            margin: 15px 0;
        }
        .refund-notice {
            background-color: #d1ecf1;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #17a2b8;
        }
        .refund-notice h3 {
            margin-top: 0;
            color: #17a2b8;
        }
        .rejection-reason {
            background-color: #fff3cd;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #ffc107;
        }
        .rejection-reason h3 {
            margin-top: 0;
            color: #856404;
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
            <h2>Withdrawal Rejected</h2>
        </div>
        
        <div class="content">
            <p>Dear {{ $user->name() }},</p>
            
            <p>We regret to inform you that your withdrawal request has been rejected.</p>
            
            <div class="withdrawal-details">
                <h3>Withdrawal Details</h3>
                <div class="amount">
                    Amount: €{{ number_format($withdrawal->amount, 2) }}
                </div>
                <p><strong>Status:</strong> Rejected</p>
                <p><strong>Request Date:</strong> {{ $withdrawal->created_at->format('Y-m-d H:i:s') }}</p>
                <p><strong>Processed Date:</strong> {{ $withdrawal->processed_at->format('Y-m-d H:i:s') }}</p>
            </div>
            
            <div class="rejection-reason">
                <h3>Rejection Reason</h3>
                <p>{{ $rejectionReason }}</p>
            </div>
            
            <div class="refund-notice">
                <h3>Refund Information</h3>
                <p><strong>Good News:</strong> The amount of €{{ number_format($withdrawal->amount, 2) }} has been refunded to your wallet balance.</p>
                <p>You can use these funds for future transactions or submit a new withdrawal request after addressing the issue mentioned above.</p>
            </div>
            
            <p>If you believe this rejection was made in error or if you have any questions, please contact our support team.</p>
            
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
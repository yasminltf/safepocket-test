<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Transaction Completed - SafePocket</title>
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
            background-color: #059669;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }
        .content {
            background-color: #f9fafb;
            padding: 30px;
            border-radius: 0 0 8px 8px;
        }
        .transaction-details {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #059669;
        }
        .payout-amount {
            font-size: 24px;
            font-weight: bold;
            color: #059669;
            text-align: center;
            padding: 20px;
            background-color: #ecfdf5;
            border-radius: 8px;
            margin: 20px 0;
        }
        .button {
            display: inline-block;
            background-color: #059669;
            color: white;
            text-decoration: none;
            padding: 12px 24px;
            border-radius: 6px;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 14px;
            color: #6b7280;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Transaction Completed</h1>
        <p>Your transaction has been marked as complete</p>
    </div>

    <div class="content">
        <p>Hello {{ $seller->name() }},</p>

        <p>Great news! Your transaction <strong>#{{ $transaction->reference_code }}</strong> has been marked as complete by our admin team.</p>

        <div class="payout-amount">
            Payment Received: €{{ number_format($payoutAmount, 2) }}
        </div>

        <div class="transaction-details">
            <h3>Transaction Details</h3>
            <p><strong>Product:</strong> {{ $transaction->product->title }}</p>
            <p><strong>Transaction ID:</strong> #{{ $transaction->reference_code }}</p>
            <p><strong>Buyer:</strong> {{ $transaction->buyer->name() }}</p>
            <p><strong>Completed by:</strong> {{ $admin->name() }}</p>
            @if($adminNotes)
            <p><strong>Admin Notes:</strong> {{ $adminNotes }}</p>
            @endif
        </div>

        <p>The payment has been credited to your SafePocket wallet and is available for immediate use or withdrawal.</p>

        <p>Thank you for being a valued member of the SafePocket community!</p>

        <p>If you have any questions, please don't hesitate to contact our support team.</p>

        <p>Best regards,<br>
        The SafePocket Team</p>
    </div>

    <div class="footer">
        <p>This is an automated email from SafePocket. Please do not reply to this email.</p>
        <p>If you need assistance, please contact our support team.</p>
    </div>
</body>
</html>

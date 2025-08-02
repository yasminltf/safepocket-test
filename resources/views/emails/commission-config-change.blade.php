<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commission Rates Updated - SafePocket</title>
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #f9f9f9;
            padding: 30px;
            border-radius: 0 0 10px 10px;
        }
        .highlight {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .details {
            background: white;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
            border-left: 4px solid #667eea;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            color: #666;
            font-size: 14px;
        }
        .button {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Commission Rates Updated</h1>
        <p>Dear {{ $user->name }},</p>
    </div>

    <div class="content">
        <p>We want to inform you about an important update to our commission structure that will affect your transactions on SafePocket.</p>

        <div class="highlight">
            <strong>Effective Date:</strong> {{ $effectiveDate }}
        </div>

        <div class="details">
            <h3>Commission Tier: {{ $commissionConfig->name }}</h3>
            <p><strong>Description:</strong> {{ $commissionConfig->description }}</p>
            
            <h4>New Rate Details:</h4>
            <ul>
                <li><strong>Transaction Range:</strong> €{{ $minAmount }} - €{{ $maxAmount }}</li>
                <li><strong>Platform Fee Rate:</strong> {{ $feeRate }}%</li>
                <li><strong>Minimum Fee:</strong> €{{ $minimumFee }}</li>
            </ul>
        </div>

        <p>This change ensures we can continue providing you with secure, reliable transaction services while maintaining competitive rates.</p>

        @php
            $currentFeeConfig = \App\Models\FeeDeductionConfig::getCurrentConfig();
            $feePaidBy = $currentFeeConfig->fee_paid_by;
        @endphp

        <p><strong>What this means for you:</strong></p>
        <ul>
            @if($feePaidBy === 'buyer')
                <li><strong>For buyers:</strong> You will pay the platform fee when making purchases</li>
                <li><strong>For sellers:</strong> You will receive the full product price without any fee deductions</li>
            @elseif($feePaidBy === 'seller')
                <li><strong>For buyers:</strong> You will pay only the product price and shipping (if applicable)</li>
                <li><strong>For sellers:</strong> The platform fee will be deducted from your payout when the transaction completes</li>
            @elseif($feePaidBy === 'both')
                <li><strong>For buyers:</strong> You will pay 50% of the platform fee</li>
                <li><strong>For sellers:</strong> 50% of the platform fee will be deducted from your payout</li>
            @endif
            <li>All existing transactions will continue to use the previous rates</li>
        </ul>

        <div style="text-align: center;">
            <a href="{{ config('app.url') }}/transactions" class="button">View Your Transactions</a>
        </div>

        <p>If you have any questions about these changes, please don't hesitate to contact our support team.</p>

        <p>Thank you for using SafePocket!</p>
    </div>

    <div class="footer">
        <p>This email was sent to {{ $user->email }}</p>
        <p>&copy; {{ date('Y') }} SafePocket. All rights reserved.</p>
    </div>
</body>
</html> 
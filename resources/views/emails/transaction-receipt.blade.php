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
        .payment-summary {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #10b981;
        }
        .payment-row {
            display: flex;
            justify-content: space-between;
            margin: 10px 0;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        .payment-row:last-child {
            border-bottom: none;
            font-weight: bold;
            font-size: 18px;
            color: #10b981;
        }
        .payment-label {
            color: #666;
        }
        .payment-value {
            color: #333;
            text-align: right;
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
            <img src="https://safepocket.eu/images/logo.svg" alt="SafePocket Logo" style="width: 56px; height: 65px;">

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
            <p><strong>{{ $transaction->transaction_type === 'service' ? 'Service' : 'Product' }}:</strong> {{ $transaction->product->title ?? 'N/A' }}</p>
            <p><strong>Payment Method:</strong> SafePocket Wallet</p>
            <p><strong>Date:</strong> {{ $receipt->generated_at->format('F j, Y \a\t g:i A') }}</p>
        </div>

        @if(isset($receipt->metadata['payment_breakdown']))
        <div class="payment-summary">
            <h3>Payment Summary</h3>
            @php
                $breakdown = $receipt->metadata['payment_breakdown'];
            @endphp

            <div class="payment-row">
                <span class="payment-label">{{ $transaction->transaction_type === 'service' ? 'Service Price' : 'Product Price' }}:</span>
                <span class="payment-value">€{{ number_format($breakdown['productPrice'], 2) }}</span>
            </div>

            @if($breakdown['shippingCost'] > 0 && $transaction->transaction_type !== 'service')
            <div class="payment-row">
                <span class="payment-label">
                    Shipping Cost
                    @if($breakdown['shippingPaidBy'] === 'buyer')
                        <small style="color: #10b981;">(Paid by you)</small>
                    @else
                        <small style="color: #e74c3c;">(Paid by seller)</small>
                    @endif
                </span>
                <span class="payment-value">€{{ number_format($breakdown['shippingCost'], 2) }}</span>
            </div>
            @endif

            @if(isset($breakdown['originalBuyerCommission']) && $breakdown['originalBuyerCommission'] > 0 || $breakdown['buyerCommission'] > 0)
            <div class="payment-row">
                <span class="payment-label">Service Fee:</span>
                <span class="payment-value">
                    @if(isset($breakdown['buyerDiscount']) && $breakdown['buyerDiscount'] > 0)
                        <span style="text-decoration: line-through; color: #9ca3af;">€{{ number_format($breakdown['originalBuyerCommission'], 2) }}</span>
                        <span style="margin-left: 8px;">€{{ number_format($breakdown['buyerCommission'], 2) }}</span>
                    @else
                        €{{ number_format($breakdown['buyerCommission'], 2) }}
                    @endif
                </span>
            </div>
            @endif

            <div class="payment-row">
                <span class="payment-label">Total Amount:</span>
                <span class="payment-value">€{{ number_format($breakdown['total'], 2) }}</span>
            </div>
        </div>
        @else
        <div class="amount">
            Total Paid: €{{ number_format($receipt->amount, 2) }}
        </div>
        @endif

        <p>Your payment has been processed and the seller has been notified. The transaction will now proceed to the {{ $transaction->transaction_type === 'service' ? 'service start' : 'shipping' }} phase.</p>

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

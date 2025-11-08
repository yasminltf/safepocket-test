<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@trans('emails.transactionReceipt.subject')</title>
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
            <img src="{{ $message->embed(public_path('logo.png')) }}" alt="@trans('emails.common.logoAlt')" style="width: 56px; height: 65px;">

            <span class="safe">Safe</span>@trans('emails.common.safePocket')
        </div>
    </div>

    <div class="content">
        <h2>@trans('emails.transactionReceipt.title')</h2>

        <p>@trans('emails.transactionReceipt.greeting', ['name' => $user->name])</p>

        <p>@trans('emails.transactionReceipt.message')</p>

        <div class="receipt-details">
            <h3>@trans('emails.transactionReceipt.receiptDetails')</h3>
            <p><strong>@trans('emails.transactionReceipt.receiptNumber'):</strong> {{ $receipt->receipt_number }}</p>
            <p><strong>@trans('emails.transactionReceipt.transactionId'):</strong> #{{ $transaction->reference_code }}</p>
            <p><strong>@trans($transaction->transaction_type === 'service' ? 'emails.transactionReceipt.service' : 'emails.transactionReceipt.product'):</strong> {{ $transaction->product->title ?? 'N/A' }}</p>
            <p><strong>@trans('emails.transactionReceipt.paymentMethod'):</strong> @trans('emails.transactionReceipt.safePocketWallet')</p>
            <p><strong>@trans('emails.transactionReceipt.date'):</strong> {{ $receipt->generated_at->format('F j, Y \a\t g:i A') }}</p>
        </div>

        @if(isset($receipt->metadata['payment_breakdown']))
        <div class='payment-summary'>
            <h3>@trans('emails.transactionReceipt.paymentSummary')</h3>
            @php
                $breakdown = $receipt->metadata['payment_breakdown'];
            @endphp

            <div class="payment-row">
                <span class="payment-label">@trans($transaction->transaction_type === 'service' ? 'emails.transactionReceipt.servicePrice' : 'emails.transactionReceipt.productPrice'):</span>
                <span class="payment-value">€{{ number_format($breakdown['productPrice'], 2) }}</span>
            </div>

            @if($breakdown['shippingCost'] > 0 && $transaction->transaction_type !== 'service')
            <div class="payment-row">
                <span class="payment-label">
                    @trans('emails.transactionReceipt.shippingCost')
                    @if($breakdown['shippingPaidBy'] === 'buyer')
                        <small style="color: #10b981;">(@trans('emails.transactionReceipt.paidByYou'))</small>
                    @else
                        <small style="color: #e74c3c;">(@trans('emails.transactionReceipt.paidBySeller'))</small>
                    @endif
                </span>
                <span class="payment-value">€{{ number_format($breakdown['shippingCost'], 2) }}</span>
            </div>
            @endif

            @if(isset($breakdown['originalBuyerCommission']) && $breakdown['originalBuyerCommission'] > 0 || $breakdown['buyerCommission'] > 0)
            <div class="payment-row">
                <span class="payment-label">@trans('emails.transactionReceipt.serviceFee'):</span>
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
                <span class="payment-label">@trans('emails.transactionReceipt.totalAmount'):</span>
                <span class="payment-value">€{{ number_format($breakdown['total'], 2) }}</span>
            </div>
        </div>
        @else
        <div class="amount">
            @trans('emails.transactionReceipt.totalPaid'): €{{ number_format($receipt->amount, 2) }}
        </div>
        @endif

        <p>@trans('emails.transactionReceipt.processingMessage', ['phase' => $transaction->transaction_type === 'service' ? trans('emails.transactionReceipt.serviceStart') : trans('emails.transactionReceipt.shipping')])</p>

        <p>@trans('emails.transactionReceipt.pdfMessage')</p>

        <div style='text-align: center;'>
            <a href='{{ route('transaction.show', $transaction->reference_code) }}' class='button'>@trans('emails.transactionReceipt.viewTransaction')</a>
        </div>
    </div>

    <div class="footer">
        <p>@trans('emails.common.sentTo', ['email' => $user->email])</p>
        <p>@trans('emails.common.copyright', ['year' => date('Y')])</p>
    </div>
</body>
</html>

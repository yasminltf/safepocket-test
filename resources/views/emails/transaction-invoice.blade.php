<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@trans('emails.transactionInvoice.subject')</title>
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
        .payment-summary {
            background-color: #e3f2fd;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #2196f3;
        }
        .payment-summary h3 {
            margin-top: 0;
            color: #2196f3;
            border-bottom: 1px solid #bbdefb;
            padding-bottom: 10px;
        }
        .payment-row {
            display: flex;
            justify-content: space-between;
            margin: 8px 0;
            padding: 5px 0;
        }
        .payment-row.total {
            border-top: 2px solid #2196f3;
            margin-top: 15px;
            padding-top: 15px;
            font-weight: bold;
            font-size: 1.1em;
        }
        .payment-label {
            color: #555;
        }
        .payment-value {
            font-weight: bold;
            color: #333;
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
            <h1>
                <img src="{{ $message->embed(public_path('logo.png')) }}" alt="@trans('emails.common.logoAlt')" style="width: 56px; height: 65px;">
            </h1>
            <h1>@trans('emails.common.safePocket')</h1>
            <h2>@trans('emails.transactionInvoice.title')</h2>
        </div>

        <div class="content">
            <p>@trans('emails.transactionInvoice.greeting', ['name' => $user->name()])</p>

            <p>@trans('emails.transactionInvoice.message')</p>

            <div class="invoice-details">
                <h3>@trans('emails.transactionInvoice.invoiceDetails')</h3>
                <p><strong>@trans('emails.transactionInvoice.invoiceNumber'):</strong> {{ $invoice->invoice_number }}</p>
                <p><strong>@trans('emails.transactionInvoice.date'):</strong> {{ $invoice->created_at->format('Y-m-d H:i:s') }}</p>
                <p><strong>@trans('emails.transactionInvoice.customer'):</strong> {{ $user->name() }}</p>
                <p><strong>@trans('emails.transactionInvoice.email'):</strong> {{ $user->email }}</p>

                <div class="amount">
                    @trans('emails.transactionInvoice.totalAmount'): €{{ number_format($invoice->amount, 2) }}
                </div>

                <p><strong>@trans('emails.transactionInvoice.description'):</strong> @trans('emails.transactionInvoice.paymentFor', ['reference' => $transaction->reference_code])</p>
                <p><strong>@trans('emails.transactionInvoice.status'):</strong> {{ ucfirst($invoice->status) }}</p>
                @if($invoice->expires_at)
                    <p><strong>@trans('emails.transactionInvoice.expires'):</strong> {{ $invoice->expires_at->format('Y-m-d H:i:s') }}</p>
                @endif
            </div>

            <div class="transaction-details">
                <h3>@trans('emails.transactionNotification.transactionDetails')</h3>
                <p><strong>@trans('emails.transactionNotification.transactionDetails') ID:</strong> #{{ $transaction->reference_code }}</p>
                <p><strong>@trans('emails.transactionNotification.product'):</strong> {{ $transaction->product->title }}</p>
                <p><strong>@trans('emails.transactionNotification.seller'):</strong> {{ $transaction->seller->name() }}</p>
            </div>

            <div class='payment-summary'>
                <h3>@trans('emails.transactionInvoice.paymentSummary')</h3>
                @if(isset($invoice->metadata['payment_breakdown']))
                    @php
                        $breakdown = $invoice->metadata['payment_breakdown'];
                        $productPrice = $breakdown['productPrice'] ?? $transaction->product->price;
                        $commission = $breakdown['buyerCommission'] ?? 0;
                        $shippingCost = $breakdown['shippingCost'] ?? 0;
                        $total = $breakdown['total'] ?? $invoice->amount;
                    @endphp

                    <div class="payment-row">
                        <span class="payment-label">@trans('emails.transactionInvoice.productPrice'):</span>
                        <span class="payment-value">€{{ number_format($productPrice, 2) }}</span>
                    </div>

                    @if($commission > 0 || (isset($breakdown['originalBuyerCommission']) && $breakdown['originalBuyerCommission'] > 0))
                        <div class="payment-row">
                            <span class="payment-label">@trans('emails.transactionInvoice.platformFee'):</span>
                            <span class="payment-value">
                                @if(isset($breakdown['buyerDiscount']) && $breakdown['buyerDiscount'] > 0)
                                    <span style="text-decoration: line-through; color: #9ca3af;">€{{ number_format($breakdown['originalBuyerCommission'], 2) }}</span>
                                    <span style="margin-left: 8px;">€{{ number_format($commission, 2) }}</span>
                                @else
                                    €{{ number_format($commission, 2) }}
                                @endif
                            </span>
                        </div>
                    @endif

                    @if($shippingCost > 0)
                        <div class="payment-row">
                            <span class="payment-label">@trans('emails.transactionInvoice.shippingCost'):</span>
                            <span class="payment-value">€{{ number_format($shippingCost, 2) }}</span>
                        </div>
                    @endif

                    <div class="payment-row total">
                        <span class="payment-label">@trans('emails.transactionInvoice.totalAmount'):</span>
                        <span class="payment-value">€{{ number_format($total, 2) }}</span>
                    </div>
                @else
                    <div class="payment-row total">
                        <span class="payment-label">@trans('emails.transactionInvoice.totalAmount'):</span>
                        <span class="payment-value">€{{ number_format($invoice->amount, 2) }}</span>
                    </div>
                @endif
            </div>

            <div class="payment-summary">
                <h3>@trans('emails.transactionInvoice.paymentInstructions')</h3>
                <p>@trans('emails.transactionInvoice.paymentAmount', ['amount' => number_format($invoice->amount, 2), 'invoiceNumber' => $invoice->invoice_number])</p>
                
                @if(isset($bankAccounts) && $bankAccounts->count() > 0)
                    <div style="margin-top: 15px;">
                        <h4>@trans('emails.transactionInvoice.availableAccounts')</h4>
                        @foreach($bankAccounts as $account)
                            <div style="background-color: #f8f9fa; padding: 10px; margin: 8px 0; border-radius: 5px; border-left: 3px solid #007bff;">
                                <p><strong>{{ $account->bank_name }}</strong></p>
                                <p><strong>@trans('emails.transactionInvoice.accountHolder'):</strong> {{ $account->account_holder_name }}</p>
                                <p><strong>@trans('emails.transactionInvoice.accountNumber'):</strong> {{ $account->account_number }}</p>
                                @if($account->bank_code)
                                    <p><strong>@trans('emails.transactionInvoice.swiftBic'):</strong> {{ $account->bank_code }}</p>
                                @endif
                                <p><strong>@trans('emails.transactionInvoice.currency'):</strong> {{ $account->currency }}</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div style="background-color: #f8f9fa; padding: 10px; margin: 8px 0; border-radius: 5px; border-left: 3px solid #007bff;">
                        <p><strong>@trans('emails.transactionInvoice.defaultAccount')</strong></p>
                        <p><strong>@trans('emails.transactionInvoice.accountHolder'):</strong> DigiXpress OÜ</p>
                        <p><strong>@trans('emails.transactionInvoice.accountNumber'):</strong> EE801010220303316229 (SEB)</p>
                        <p><strong>@trans('emails.transactionInvoice.accountNumber'):</strong> EE327700771010772893 (LHV)</p>
                    </div>
                @endif
            </div>

            <p>@trans('emails.transactionInvoice.processingMessage')</p>

            <p>@trans('emails.transactionInvoice.contactSupport')</p>

            <p>Best regards,<br>
            @trans('emails.common.safePocket') Team</p>
        </div>

        <div class="footer">
            <p>@trans('emails.common.automatedMessage')</p>
            <p>@trans('emails.common.copyright', ['year' => date('Y')])</p>
        </div>
    </div>
</body>
</html>

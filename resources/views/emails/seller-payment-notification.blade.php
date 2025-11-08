<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@trans('emails.sellerPaymentNotification.subject')</title>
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
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #22D15E;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #22D15E;
            margin-bottom: 10px;
        }
        .title {
            font-size: 20px;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }
        .subtitle {
            color: #666;
            font-size: 14px;
        }
        .content {
            margin-bottom: 30px;
        }
        .greeting {
            font-size: 16px;
            margin-bottom: 20px;
        }
        .message {
            margin-bottom: 20px;
            line-height: 1.8;
        }
        .transaction-details {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #22D15E;
        }
        .transaction-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding: 5px 0;
        }
        .transaction-label {
            font-weight: bold;
            color: #555;
        }
        .transaction-value {
            color: #333;
        }
        .payment-summary {
            background-color: #e8f5e8;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            border: 1px solid #22D15E;
        }
        .payment-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            padding: 3px 0;
        }
        .payment-label {
            color: #555;
        }
        .payment-value {
            font-weight: bold;
            color: #333;
        }
        .total-row {
            border-top: 2px solid #22D15E;
            padding-top: 10px;
            margin-top: 10px;
            font-weight: bold;
            font-size: 16px;
        }
        .action-buttons {
            text-align: center;
            margin: 30px 0;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            margin: 0 10px;
            background-color: #22D15E;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            transition: background-color 0.3s;
        }
        .btn:hover {
            background-color: #1aad4a;
        }
        .btn-secondary {
            background-color: #6c757d;
        }
        .btn-secondary:hover {
            background-color: #545b62;
        }
        .important-note {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .important-note h4 {
            color: #856404;
            margin-top: 0;
            margin-bottom: 10px;
        }
        .important-note p {
            color: #856404;
            margin: 5px 0;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            color: #666;
            font-size: 12px;
        }
        .contact-info {
            margin-top: 15px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 8px;
            text-align: center;
        }
        .contact-info p {
            margin: 5px 0;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="{{ $message->embed(public_path('logo.png')) }}" alt="SafePocket Logo" style="width: 56px; height: 65px; margin-bottom: 15px;">
            <div class="title">@trans('emails.sellerPaymentNotification.title')</div>
            <div class="subtitle">@trans('emails.sellerPaymentNotification.subtitle')</div>
        </div>

        <div class="content">
            <div class="greeting">
                @trans('emails.sellerPaymentNotification.greeting', ['name' => $seller->name()])
            </div>

            <div class="message">
                @trans('emails.sellerPaymentNotification.message', [
                    'buyer' => '<strong>' . $buyer->name() . '</strong>',
                    'action' => $transaction->isServiceTransaction() ? 'start your service' : 'ship the product'
                ])
            </div>

            <div class="transaction-details">
                <h3 style="margin-top: 0; color: #22D15E;">@trans('emails.sellerPaymentNotification.transactionDetails')</h3>
                <div class="transaction-row">
                    <span class="transaction-label">@trans('emails.sellerPaymentNotification.transactionId'):</span>
                    <span class="transaction-value">#{{ $transaction->reference_code }}</span>
                </div>
                <div class="transaction-row">
                    <span class="transaction-label">@trans($transaction->isServiceTransaction() ? 'emails.sellerPaymentNotification.service' : 'emails.sellerPaymentNotification.product'):</span>
                    <span class="transaction-value">{{ $transaction->product->title }}</span>
                </div>
                <div class="transaction-row">
                    <span class="transaction-label">@trans($transaction->isServiceTransaction() ? 'emails.sellerPaymentNotification.client' : 'emails.sellerPaymentNotification.buyer'):</span>
                    <span class="transaction-value">{{ $buyer->name() }}</span>
                </div>
                <div class="transaction-row">
                    <span class="transaction-label">@trans('emails.sellerPaymentNotification.paymentDate'):</span>
                    <span class="transaction-value">{{ now()->format('F j, Y \a\t g:i A') }}</span>
                </div>
            </div>

            <div class="important-note">
                <h4>@trans('emails.sellerPaymentNotification.importantNextSteps')</h4>
                @if ($transaction->isServiceTransaction())
                <p><strong>1. @trans('emails.sellerPaymentNotification.startService')</strong> @trans('emails.sellerPaymentNotification.startServiceText')</p>
                @else
                <p><strong>1. @trans('emails.sellerPaymentNotification.shipProduct')</strong> @trans('emails.sellerPaymentNotification.shipProductText')</p>
                @endif
                <p><strong>2. @trans('emails.sellerPaymentNotification.updateTracking')</strong> @trans('emails.sellerPaymentNotification.updateTrackingText', ['action' => $transaction->isServiceTransaction() ? 'finished the service' : 'shipped'])</p>
                <p><strong>3. @trans('emails.sellerPaymentNotification.paymentRelease')</strong> @trans('emails.sellerPaymentNotification.paymentReleaseText', ['confirmation' => $transaction->isServiceTransaction() ? 'client confirms the service' : 'buyer confirms delivery'])</p>
            </div>

            <div class="action-buttons">
                <a href="{{ route('transaction.show', $transaction->reference_code) }}" class="btn">
                    @trans('emails.sellerPaymentNotification.viewTransaction')
                </a>
                <a href="{{ route('chat.show', $transaction->id) }}" class="btn btn-secondary">
                    @trans($transaction->isServiceTransaction() ? 'emails.sellerPaymentNotification.contactClient' : 'emails.sellerPaymentNotification.contactBuyer')
                </a>
            </div>

            <div class="message">
                @if (!$transaction->isServiceTransaction())
                    @if($transaction->parcelMachine)
                        <p><strong>@trans('emails.sellerPaymentNotification.parcelMachineDetails'):</strong><br>
                        <strong>@trans('emails.sellerPaymentNotification.parcelMachineName'):</strong> {{ $transaction->parcelMachine->name }}<br>
                        <strong>@trans('emails.sellerPaymentNotification.parcelMachineAddress'):</strong> {{ $transaction->parcelMachine->address }}, {{ $transaction->parcelMachine->city }} {{ $transaction->parcelMachine->zip }}
                        </p>
                    @elseif($transaction->delivery_address)
                        <p><strong>@trans('emails.sellerPaymentNotification.deliveryAddress'):</strong><br>
                        {{ $transaction->delivery_address }}
                        </p>
                    @else
                        <p><strong>@trans('emails.sellerPaymentNotification.deliveryAddress'):</strong><br>
                        @trans('emails.sellerPaymentNotification.deliveryAddressText')
                        </p>
                    @endif
                @endif
                
                <p>@trans('emails.sellerPaymentNotification.supportMessage')</p>
            </div>
        </div>

        <div class="contact-info">
            <p><strong>@trans('emails.sellerPaymentNotification.needHelp')</strong></p>
            <p>@trans('emails.sellerPaymentNotification.supportEmail')</p>
            <p>@trans('emails.sellerPaymentNotification.helpCenter')</p>
        </div>

        <div class="footer">
            <p>@trans('emails.sellerPaymentNotification.footer')</p>
            <p>@trans('emails.sellerPaymentNotification.copyright', ['year' => date('Y')])</p>
        </div>
    </div>
</body>
</html> 
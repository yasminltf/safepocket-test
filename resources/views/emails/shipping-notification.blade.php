<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@trans('emails.shippingNotification.subject')</title>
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
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            /*background: linear-gradient(135deg, #22D15E 0%, #1aad4a 100%);*/
            color: black;
            padding: 30px 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: bold;
        }
        .header p {
            margin: 10px 0 0 0;
            font-size: 16px;
            opacity: 0.9;
        }
        .content {
            padding: 30px 20px;
        }
        .shipping-icon {
            text-align: center;
            font-size: 48px;
            margin: 20px 0;
        }
        .transaction-details {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            border-left: 4px solid #22D15E;
        }
        .transaction-details h3 {
            margin-top: 0;
            color: #22D15E;
            font-size: 18px;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            margin: 10px 0;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            font-weight: bold;
            color: #666;
        }
        .detail-value {
            color: #333;
        }
        .tracking-info {
            background-color: #e8f5e8;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            border-left: 4px solid #22D15E;
        }
        .tracking-info h3 {
            margin-top: 0;
            color: #22D15E;
        }
        .action-buttons {
            text-align: center;
            margin: 30px 0;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background-color: #22D15E;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            margin: 0 10px;
            transition: background-color 0.3s;
        }
        .btn:hover {
            background-color: #1aad4a;
        }
        .btn-secondary {
            background-color: #6c757d;
        }
        .btn-secondary:hover {
            background-color: #5a6268;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            color: #666;
            font-size: 14px;
        }
        .important-note {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 6px;
            padding: 15px;
            margin: 20px 0;
        }
        .important-note h4 {
            margin-top: 0;
            color: #856404;
        }
        .receipt-info {
            background-color: #d1ecf1;
            border: 1px solid #bee5eb;
            border-radius: 6px;
            padding: 15px;
            margin: 20px 0;
        }
        .receipt-info h4 {
            margin-top: 0;
            color: #0c5460;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="{{ $message->embed(public_path('logo.png')) }}" alt="@trans('emails.common.logoAlt')" style="width: 56px; height: 65px;">

            <h1>🚚 @trans('emails.shippingNotification.title')</h1>
            <p>@trans('emails.shippingNotification.subtitle')</p>
        </div>

        <div class="content">
            <div class="shipping-icon">📦</div>

            <p>@trans('emails.shippingNotification.greeting', ['name' => $buyer->name])</p>

            <p>@trans('emails.shippingNotification.message', ['seller' => $seller->name, 'reference' => $transaction->reference_code])</p>

            <div class="transaction-details">
                <h3>📋 @trans('emails.shippingNotification.transactionDetails')</h3>

                <div class="detail-row">
                    <span class="detail-label">@trans('emails.shippingNotification.transactionId'):</span>
                    <span class="detail-value">#{{ $transaction->reference_code }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">@trans('emails.shippingNotification.product'):</span>
                    <span class="detail-value">{{ $transaction->product->title }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">@trans('emails.shippingNotification.seller'):</span>
                    <span class="detail-value">{{ $seller->name }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">@trans('emails.shippingNotification.shippedDate'):</span>
                    <span class="detail-value">{{ $shipping->shipped_at->format('F j, Y \a\t g:i A') }}</span>
                </div>

                @if($transaction->parcelMachine)
                    <div class="detail-row">
                        <span class="detail-label">@trans('emails.shippingNotification.deliveryMethod'):</span>
                        <span class="detail-value">@trans('emails.shippingNotification.parcelMachine')</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">@trans('emails.shippingNotification.parcelMachineName'):</span>
                        <span class="detail-value">{{ $transaction->parcelMachine->name }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">@trans('emails.shippingNotification.parcelMachineAddress'):</span>
                        <span class="detail-value">{{ $transaction->parcelMachine->address }}, {{ $transaction->parcelMachine->city }}</span>
                    </div>
                @elseif($transaction->delivery_address)
                    <div class="detail-row">
                        <span class="detail-label">@trans('emails.shippingNotification.deliveryMethod'):</span>
                        <span class="detail-value">@trans('emails.shippingNotification.homeDelivery')</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">@trans('emails.shippingNotification.deliveryAddress'):</span>
                        <span class="detail-value">{{ $transaction->delivery_address }}</span>
                    </div>
                @endif
            </div>

            @if($shipping->tracking_code)
            <div class="tracking-info">
                <h3>📮 @trans('emails.shippingNotification.trackingInformation')</h3>

                <div class="detail-row">
                    <span class="detail-label">@trans('emails.shippingNotification.trackingCode'):</span>
                    <span class="detail-value"><strong>{{ $shipping->tracking_code }}</strong></span>
                </div>

                @if($shipping->website)
                <div class="detail-row">
                    <span class="detail-label">@trans('emails.shippingNotification.trackingWebsite'):</span>
                    <span class="detail-value">
                        <a href="{{ $shipping->website }}" target="_blank" style="color: #22D15E;">{{ $shipping->website }}</a>
                    </span>
                </div>
                @endif

                @if($shipping->description)
                <div class="detail-row">
                    <span class="detail-label">@trans('emails.shippingNotification.additionalNotes'):</span>
                    <span class="detail-value">{{ $shipping->description }}</span>
                </div>
                @endif
            </div>
            @endif

            @if($shipping->receipt_path)
            <div class="receipt-info">
                <h3>🧾 @trans('emails.shippingNotification.shippingReceipt')</h3>
                <p>@trans('emails.shippingNotification.receiptMessage')</p>
            </div>
            @endif

            <div class="important-note">
                <h4>⚠️ @trans('emails.shippingNotification.safetyInstructions')</h4>
                <p><strong>@trans('emails.shippingNotification.inspectionNotice')</strong></p>

                <p><strong>@trans('emails.shippingNotification.videoRecommendation')</strong></p>
                <ul style="margin: 10px 0; padding-left: 20px;">
                    <li>@trans('emails.shippingNotification.videoPoint1')</li>
                    <li>@trans('emails.shippingNotification.videoPoint2')</li>
                    <li>@trans('emails.shippingNotification.videoPoint3')</li>
                </ul>

                <p><strong>@trans('emails.shippingNotification.documentationNotice')</strong></p>

                <p>@trans('emails.shippingNotification.confirmationInstructions')</p>
            </div>

            <div class="action-buttons">
                <a href="{{ route('transaction.show', $transaction->reference_code) }}" class="btn">
                    @trans('emails.shippingNotification.viewTransaction')
                </a>
                <a href="{{ route('chat.index') }}" class="btn btn-secondary">
                    @trans('emails.shippingNotification.contactSeller')
                </a>
            </div>

            <p>@trans('emails.shippingNotification.trackingInstructions')</p>

            <p>@trans('emails.shippingNotification.thankYou')</p>
        </div>

        <div class="footer">
            <p>@trans('emails.common.automatedMessage')</p>
            <p>@trans('emails.common.contactSupport')</p>
            <p>@trans('emails.common.copyright', ['year' => date('Y')])</p>
        </div>
    </div>
</body>
</html>

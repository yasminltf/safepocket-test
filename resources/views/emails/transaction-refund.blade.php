<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@trans('emails.transactionRefund.subject')</title>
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
            background-color: #3b82f6;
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
            border-left: 4px solid #3b82f6;
        }
        .refund-amount {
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
            background-color: #3b82f6;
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
        <h1>@trans('emails.transactionRefund.title')</h1>
        <p>@trans('emails.transactionRefund.subtitle')</p>
    </div>

    <div class="content">
        <p>@trans('emails.transactionRefund.greeting', ['name' => $buyer->name()])</p>

        <p>@trans('emails.transactionRefund.message', ['reference' => $transaction->reference_code])</p>

        <div class="refund-amount">
            @trans('emails.transactionRefund.refundAmount'): €{{ number_format($refundAmount, 2) }}
        </div>

        <div class="transaction-details">
            <h3>@trans('emails.transactionRefund.transactionDetails')</h3>
            <p><strong>@trans('emails.transactionRefund.product'):</strong> {{ $transaction->product->title }}</p>
            <p><strong>@trans('emails.transactionRefund.transactionId'):</strong> #{{ $transaction->reference_code }}</p>
            <p><strong>@trans('emails.transactionRefund.originalAmount'):</strong> €{{ number_format($transaction->product->price, 2) }}</p>
            <p><strong>@trans('emails.transactionRefund.processedBy'):</strong> {{ $admin->name() }}</p>
            @if($refundReason)
            <p><strong>@trans('emails.transactionRefund.reason'):</strong> {{ $refundReason }}</p>
            @endif
        </div>

        <p>@trans('emails.transactionRefund.walletCredit')</p>

        <p>@trans('emails.transactionRefund.contactSupport')</p>

        <p>@trans('emails.transactionRefund.thankYou')</p>

        <p>Best regards,<br>
        @trans('emails.common.safePocket') Team</p>
    </div>

    <div class="footer">
        <p>@trans('emails.common.automatedMessage')</p>
        <p>@trans('emails.common.contactSupport')</p>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@trans('emails.withdrawalRejected.subject')</title>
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
            <h1>@trans('emails.common.safePocket')</h1>
            <h2>@trans('emails.withdrawalRejected.title')</h2>
        </div>
        
        <div class="content">
            <p>@trans('emails.withdrawalRejected.greeting', ['name' => $user->name()])</p>
            
            <p>@trans('emails.withdrawalRejected.message')</p>
            
            <div class="withdrawal-details">
                <h3>@trans('emails.withdrawalRejected.withdrawalDetails')</h3>
                <div class="amount">
                    @trans('emails.withdrawalRejected.amount'): €{{ number_format($withdrawal->amount, 2) }}
                </div>
                <p><strong>@trans('emails.withdrawalRejected.status'):</strong> @trans('emails.withdrawalRejected.rejected')</p>
                <p><strong>@trans('emails.withdrawalRejected.requestDate'):</strong> {{ $withdrawal->created_at->format('Y-m-d H:i:s') }}</p>
                <p><strong>@trans('emails.withdrawalRejected.processedAt'):</strong> {{ $withdrawal->processed_at->format('Y-m-d H:i:s') }}</p>
            </div>
            
            <div class="rejection-reason">
                <h3>@trans('emails.withdrawalRejected.rejectionReason')</h3>
                <p>{{ $rejectionReason }}</p>
            </div>
            
            <div class="refund-notice">
                <h3>@trans('emails.withdrawalRejected.refundInformation')</h3>
                <p><strong>@trans('emails.withdrawalRejected.goodNews'):</strong> @trans('emails.withdrawalRejected.refundMessage', ['amount' => number_format($withdrawal->amount, 2)])</p>
                <p>@trans('emails.withdrawalRejected.refundInstructions')</p>
            </div>
            
            <p>@trans('emails.withdrawalRejected.contactSupport')</p>
            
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
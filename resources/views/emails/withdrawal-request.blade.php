<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@trans('emails.withdrawalRequest.subject')</title>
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
            border-bottom: 2px solid #ffc107;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #ffc107;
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
            border-left: 4px solid #ffc107;
        }
        .withdrawal-details h3 {
            margin-top: 0;
            color: #ffc107;
        }
        .amount {
            font-size: 1.5em;
            font-weight: bold;
            color: #ffc107;
            text-align: center;
            padding: 15px;
            background-color: #fff8e1;
            border-radius: 8px;
            margin: 15px 0;
        }
        .bank-details {
            background-color: #e3f2fd;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #2196f3;
        }
        .bank-details h3 {
            margin-top: 0;
            color: #2196f3;
        }
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
            font-weight: bold;
            margin: 15px 0;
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
            <h2>@trans('emails.withdrawalRequest.title')</h2>
        </div>
        
        <div class="content">
            <p>@trans('emails.withdrawalRequest.greeting', ['name' => $user->name()])</p>
            
            <p>@trans('emails.withdrawalRequest.message')</p>
            
            <div class="status-pending">
                @trans('emails.withdrawalRequest.status'): @trans('emails.withdrawalRequest.pendingReview')
            </div>
            
            <div class="withdrawal-details">
                <h3>@trans('emails.withdrawalRequest.withdrawalDetails')</h3>
                <div class="amount">
                    @trans('emails.withdrawalRequest.amount'): €{{ number_format($withdrawal->amount, 2) }}
                </div>
                <p><strong>@trans('emails.withdrawalRequest.requestDate'):</strong> {{ $withdrawal->created_at->format('Y-m-d H:i:s') }}</p>
                <p><strong>@trans('emails.withdrawalRequest.transactionId'):</strong> #{{ $withdrawal->id }}</p>
                @if(isset($withdrawal->metadata['net_amount']))
                    <p><strong>@trans('emails.withdrawalRequest.netAmount'):</strong> €{{ number_format($withdrawal->metadata['net_amount'], 2) }}</p>
                @endif
                @if(isset($withdrawal->metadata['fee']) && $withdrawal->metadata['fee'] > 0)
                    <p><strong>@trans('emails.withdrawalRequest.fee'):</strong> €{{ number_format($withdrawal->metadata['fee'], 2) }}</p>
                @endif
            </div>
            
            <div class="bank-details">
                <h3>@trans('emails.withdrawalRequest.bankTransferDetails')</h3>
                <p><strong>@trans('emails.withdrawalRequest.bank'):</strong> {{ $withdrawal->metadata['bank_name'] ?? 'N/A' }}</p>
                <p><strong>@trans('emails.withdrawalRequest.iban'):</strong> {{ $withdrawal->metadata['iban'] ?? 'N/A' }}</p>
                <p><strong>@trans('emails.withdrawalRequest.accountHolder'):</strong> {{ $withdrawal->metadata['full_name'] ?? 'N/A' }}</p>
            </div>
            
            <p><strong>@trans('emails.withdrawalRequest.whatHappensNext')</strong></p>
            <ul>
                <li>@trans('emails.withdrawalRequest.step1')</li>
                <li>@trans('emails.withdrawalRequest.step2')</li>
                <li>@trans('emails.withdrawalRequest.step3')</li>
                <li>@trans('emails.withdrawalRequest.step4')</li>
            </ul>
            
            <p>@trans('emails.withdrawalRequest.trackStatus')</p>
            
            <p>@trans('emails.withdrawalRequest.contactSupport')</p>
            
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
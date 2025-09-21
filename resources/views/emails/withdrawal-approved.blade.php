<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@trans('emails.withdrawalApproved.subject')</title>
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
            border-bottom: 2px solid #28a745;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #28a745;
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
            border-left: 4px solid #28a745;
        }
        .withdrawal-details h3 {
            margin-top: 0;
            color: #28a745;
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
            <h2>@trans('emails.withdrawalApproved.title')</h2>
        </div>
        
        <div class="content">
            <p>@trans('emails.withdrawalApproved.greeting', ['name' => $user->name()])</p>
            
            <p>@trans('emails.withdrawalApproved.message')</p>
            
            <div class="withdrawal-details">
                <h3>@trans('emails.withdrawalApproved.title')</h3>
                <div class="amount">
                    @trans('emails.withdrawalApproved.amount'): €{{ number_format($withdrawal->amount, 2) }}
                </div>
                <p><strong>@trans('emails.withdrawalApproved.status'):</strong> @trans('emails.withdrawalApproved.approved')</p>
                <p><strong>@trans('emails.withdrawalApproved.requestDate'):</strong> {{ $withdrawal->created_at->format('Y-m-d H:i:s') }}</p>
                <p><strong>@trans('emails.withdrawalApproved.processedAt'):</strong> {{ $withdrawal->processed_at->format('Y-m-d H:i:s') }}</p>
            </div>
            
            <div class="bank-details">
                <h3>@trans('emails.withdrawalApproved.bankTransferDetails')</h3>
                <p><strong>@trans('emails.withdrawalApproved.bank'):</strong> {{ $withdrawal->metadata['bank_name'] ?? 'N/A' }}</p>
                <p><strong>@trans('emails.withdrawalApproved.iban'):</strong> {{ $withdrawal->metadata['iban'] ?? 'N/A' }}</p>
                <p><strong>@trans('emails.withdrawalApproved.accountHolder'):</strong> {{ $withdrawal->metadata['full_name'] ?? 'N/A' }}</p>
                <p><strong>@trans('emails.withdrawalApproved.netAmount'):</strong> €{{ number_format($withdrawal->metadata['net_amount'] ?? $withdrawal->amount, 2) }}</p>
                @if(isset($withdrawal->metadata['fee']) && $withdrawal->metadata['fee'] > 0)
                    <p><strong>@trans('emails.withdrawalApproved.fee'):</strong> €{{ number_format($withdrawal->metadata['fee'], 2) }}</p>
                @endif
            </div>
            
            <p><strong>@trans('emails.withdrawalApproved.processingTime'):</strong> @trans('emails.withdrawalApproved.processingTimeMessage')</p>
            
            <p>@trans('emails.withdrawalApproved.contactSupport')</p>
            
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
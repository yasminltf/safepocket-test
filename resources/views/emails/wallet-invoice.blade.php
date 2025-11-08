<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@trans('emails.walletInvoice.subject')</title>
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
            background-color: #22D15E;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }
        .content {
            background-color: #f9f9f9;
            padding: 30px;
            border-radius: 0 0 8px 8px;
        }
        .invoice-details {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border: 1px solid #ddd;
        }
        .amount {
            font-size: 24px;
            font-weight: bold;
            color: #22D15E;
            text-align: center;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            color: #666;
            font-size: 12px;
        }
        .button {
            display: inline-block;
            background-color: #22D15E;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 6px;
            margin: 20px 0;
        }
        .logo {
            width: 56px;
            height: 65px;
            display: block;
            margin: 0 auto 15px;
        }
    </style>
</head>
<body>
    <div class="header">
        <img src="{{ $message->embed(public_path('logo.png')) }}" alt="@trans('emails.common.logoAlt')" class="logo">
        <h2>@trans('emails.walletInvoice.title')</h2>
    </div>
    
    <div class="content">
        <p>@trans('emails.walletInvoice.greeting', ['name' => $user->name()])</p>
        
        <p>@trans('emails.walletInvoice.message')</p>
        
        <div class="invoice-details">
            <h3>@trans('emails.walletInvoice.invoiceDetails')</h3>
            <p><strong>@trans('emails.walletInvoice.invoiceNumber'):</strong> {{ $invoice->invoice_number }}</p>
            <p><strong>@trans('emails.walletInvoice.date'):</strong> {{ $invoice->created_at->format('Y-m-d H:i:s') }}</p>
            <p><strong>@trans('emails.walletInvoice.customer'):</strong> {{ $user->name() }}</p>
            <p><strong>@trans('emails.walletInvoice.email'):</strong> {{ $user->email }}</p>
            
            <div class="amount">
                @trans('emails.walletInvoice.amount'): €{{ number_format($invoice->amount, 2) }}
            </div>
            
            <p><strong>@trans('emails.walletInvoice.description'):</strong> @trans('emails.walletInvoice.descriptionText')</p>
            <p><strong>@trans('emails.walletInvoice.status'):</strong> {{ ucfirst($invoice->status) }}</p>
            @if($invoice->expires_at)
                <p><strong>@trans('emails.walletInvoice.expires'):</strong> {{ $invoice->expires_at->format('Y-m-d H:i:s') }}</p>
            @endif
        </div>
        
        <div class="invoice-details">
            <h3>@trans('emails.walletInvoice.paymentInstructions')</h3>
            <p>@trans('emails.walletInvoice.paymentAmount', ['amount' => number_format($invoice->amount, 2), 'invoiceNumber' => $invoice->invoice_number])</p>
            
            @if(isset($bankAccounts) && $bankAccounts->count() > 0)
                <div style="margin-top: 15px;">
                    <h4>@trans('emails.walletInvoice.availableAccounts')</h4>
                    @foreach($bankAccounts as $account)
                        <div style="background-color: #f8f9fa; padding: 10px; margin: 8px 0; border-radius: 5px; border-left: 3px solid #22D15E;">
                            <p><strong>{{ $account->bank_name }}</strong></p>
                            <p><strong>@trans('emails.walletInvoice.accountHolder'):</strong> {{ $account->account_holder_name }}</p>
                            <p><strong>@trans('emails.walletInvoice.accountNumber'):</strong> {{ $account->account_number }}</p>
                            @if($account->bank_code)
                                <p><strong>@trans('emails.walletInvoice.swiftBic'):</strong> {{ $account->bank_code }}</p>
                            @endif
                            <p><strong>@trans('emails.walletInvoice.currency'):</strong> {{ $account->currency }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <div style="background-color: #f8f9fa; padding: 10px; margin: 8px 0; border-radius: 5px; border-left: 3px solid #22D15E;">
                    <p><strong>@trans('emails.walletInvoice.defaultAccount')</strong></p>
                    <p><strong>@trans('emails.walletInvoice.accountHolder'):</strong> DigiXpress OÜ</p>
                    <p><strong>@trans('emails.walletInvoice.accountNumber'):</strong> EE801010220303316229 (SEB)</p>
                    <p><strong>@trans('emails.walletInvoice.accountNumber'):</strong> EE327700771010772893 (LHV)</p>
                </div>
            @endif
        </div>
        
        <p>@trans('emails.walletInvoice.autoCredit')</p>
        
        <p>@trans('emails.walletInvoice.contactSupport')</p>
        
        <p>Best regards,<br>
        @trans('emails.common.safePocket') Team</p>
    </div>
    
    <div class="footer">
        <p>@trans('emails.common.automatedMessage')</p>
        <p>@trans('emails.common.copyright', ['year' => date('Y')])</p>
    </div>
</body>
</html> 
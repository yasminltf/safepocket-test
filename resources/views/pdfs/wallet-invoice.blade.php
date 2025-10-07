<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wallet Deposit Invoice - {{ $invoice->invoice_number }}</title>
    <style>
        @page {
            margin: 15mm;
            size: A4;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            line-height: 1.3;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
            border-bottom: 2px solid #10b981;
            padding-bottom: 15px;
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #10b981, #059669);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
            font-weight: bold;
        }

        .logo-text {
            font-size: 16px;
            font-weight: bold;
            color: #10b981;
        }

        .invoice-info {
            text-align: center;
        }

        .invoice-number {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 3px;
        }

        .order-date {
            font-size: 12px;
            color: #666;
        }

        .company-info {
            text-align: right;
            font-size: 9px;
            line-height: 1.2;
        }

        .company-name {
            font-weight: bold;
            font-size: 12px;
            margin-bottom: 3px;
        }

        .section {
            margin-bottom: 18px;
        }

        .section-title {
            font-size: 12px;
            font-weight: bold;
            color: #10b981;
            margin-bottom: 8px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 3px;
        }

        .customer-info {
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 6px;
            background-color: #f9f9f9;
            margin-bottom: 18px;
        }

        .customer-title {
            font-weight: bold;
            color: #10b981;
            margin-bottom: 10px;
            font-size: 11px;
        }

        .customer-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            font-size: 9px;
            line-height: 1.3;
        }

        .customer-details p {
            margin: 2px 0;
        }

        .item-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .item-table th {
            background-color: #10b981;
            color: white;
            padding: 8px;
            text-align: left;
            font-size: 10px;
            font-weight: bold;
        }

        .item-table td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
            font-size: 9px;
        }

        .item-description {
            width: 60%;
        }

        .item-amount {
            width: 40%;
            text-align: left;
        }

        .total-section {
            text-align: right;
            margin-top: 15px;
        }

        .total-amount {
            font-size: 16px;
            font-weight: bold;
            color: #10b981;
            margin-bottom: 3px;
        }

        .total-words {
            font-size: 9px;
            color: #666;
            font-style: italic;
        }

        .notes-section {
            margin-top: 20px;
            padding: 12px;
            background-color: #f9f9f9;
            border-radius: 6px;
            border-left: 4px solid #10b981;
        }

        .notes-title {
            font-weight: bold;
            color: #10b981;
            margin-bottom: 6px;
            font-size: 11px;
        }

        .notes-content {
            font-size: 8px;
            line-height: 1.3;
        }

        .notes-content p {
            margin: 3px 0;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 8px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }

        .bank-info {
            background-color: #e8f5e8;
            padding: 12px;
            border-radius: 6px;
            margin: 15px 0;
            border: 1px solid #4CAF50;
        }

        .bank-title {
            font-weight: bold;
            color: #2E7D32;
            margin-bottom: 6px;
            font-size: 11px;
        }

        .bank-details {
            font-size: 9px;
            line-height: 1.3;
        }

        .bank-details p {
            margin: 2px 0;
        }

        .safepocket-logo {
            text-align: center;
            margin-bottom: 5px;
        }

        .safepocket-logo svg {
            width: 80px;
            height: 93px;
        }
    </style>
</head>
<body>
    <div class="safepocket-logo">
        <img src="logo-lg.png" alt="SafePocket Logo" style="width: 56px; height: 65px;">
    </div>

    <div class="header">
        <div class="invoice-info">
            <div class="invoice-number">@trans('pdfs.walletInvoice.paymentDescription'): {{ $invoice->invoice_number }}</div>
            <div class="order-date">@trans('pdfs.walletInvoice.orderDate'): {{ $invoice->created_at->format('d.m.Y') }}</div>
        </div>

        <div class="company-info">
            <div class="company-name">{{ $company['name'] ?? 'DigiXpress OÜ' }}</div>
            <div>Reg.nr: {{ $company['registration_number'] ?? '17068120' }}</div>
            <div>{{ $company['address'] ?? 'Tedre tn 27-35, 11311, Tallinn, Estonia' }}</div>
            <div>{{ $company['website'] ?? 'SafePocket.eu' }}</div>
            <div>{{ $contact['support_phone'] ?? '+372 5550 6004' }}</div>
            <div>Beneficiary name: {{ $company['name'] ?? 'DigiXpress OÜ' }}</div>
        </div>
    </div>

    <div style="text-align: center; margin-bottom: 15px; font-size: 9px; color: #666;">
        @trans('pdfs.walletInvoice.footerMessage')
    </div>

    <div class="section">
        <div class="section-title">@trans('pdfs.walletInvoice.customerInformation')</div>
        <div class="customer-info">
            <div class="customer-title">@trans('pdfs.walletInvoice.customerDetails')</div>
            <div class="customer-details">
                <div>
                    <p><strong>@trans('pdfs.walletInvoice.name'):</strong> {{ $user->name() }}</p>
                    <p><strong>@trans('pdfs.walletInvoice.email'):</strong> {{ $user->email }}</p>
                </div>
                <div>
                    <p><strong>@trans('pdfs.walletInvoice.phone'):</strong> {{ $user->phone ?? 'N/A' }}</p>
                    <p><strong>@trans('pdfs.walletInvoice.location'):</strong> {{ $user->country ?? 'Estonia' }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="section">
        <div class="section-title">@trans('pdfs.walletInvoice.depositDetails')</div>
        <table class="item-table">
            <thead>
                <tr>
                    <th class="item-description">@trans('pdfs.walletInvoice.description')</th>
                    <th class="item-amount">@trans('pdfs.walletInvoice.amount')</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="item-description">
                        <strong>@trans('pdfs.walletInvoice.walletDeposit')</strong><br>
                        <small style="color: #666;">
                            @trans('pdfs.walletInvoice.depositToWallet')<br>
                            @trans('pdfs.walletInvoice.userId'): {{ \App\Services\InvoicePdfService::formatUserId($user->id) }}
                        </small>
                    </td>
                    <td class="item-amount">{{ \App\Services\InvoicePdfService::formatCurrency($invoice->amount) }}</td>
                </tr>
            </tbody>
        </table>

        <div class="total-section">
            <div class="total-amount">@trans('pdfs.walletInvoice.total'): {{ \App\Services\InvoicePdfService::formatCurrency($invoice->amount) }}</div>
            <div class="total-words">@trans('pdfs.walletInvoice.totalInWords', ['amount' => \App\Services\InvoicePdfService::numberToWords($invoice->amount)])</div>
        </div>
    </div>

    @if(isset($bankAccounts) && $bankAccounts->count() > 0)
    <div class="bank-info">
        <div class="bank-title">@trans('pdfs.walletInvoice.paymentInformation')</div>
        <div class="bank-details">
            <table style="width: 100%; border-collapse: collapse; margin-bottom: 10px;">
                @foreach($bankAccounts->chunk(3) as $accountChunk)
                    <tr>
                        @foreach($accountChunk as $account)
                            <td style="width: 33.33%; padding: 8px; vertical-align: top;">
                                <div style="background-color: #f0f8f0; border-radius: 4px; padding: 8px;">
                                    <p style="margin: 2px 0;"><strong>@trans('pdfs.walletInvoice.bank'):</strong> {{ $account->bank_name }}</p>
                                    <p style="margin: 2px 0;"><strong>@trans('pdfs.walletInvoice.accountHolder'):</strong> {{ $account->account_holder_name }}</p>
                                    <p style="margin: 2px 0;"><strong>@trans('pdfs.walletInvoice.accountNumber'):</strong> {{ $account->account_number }}</p>
                                    @if($account->bank_code)
                                        <p style="margin: 2px 0;"><strong>@trans('pdfs.walletInvoice.swiftBic'):</strong> {{ $account->bank_code }}</p>
                                    @endif
                                    <p style="margin: 2px 0;"><strong>@trans('pdfs.walletInvoice.currency'):</strong> {{ $account->currency }}</p>
                                </div>
                            </td>
                        @endforeach
                        @for($i = count($accountChunk); $i < 3; $i++)
                            <td style="width: 33.33%; padding: 8px;"></td>
                        @endfor
                    </tr>
                @endforeach
            </table>
            <p><strong>@trans('pdfs.walletInvoice.reference'):</strong> {{ $invoice->invoice_number }}</p>
        </div>
    </div>
    @else
    <div class="bank-info">
        <div class="bank-title">@trans('pdfs.walletInvoice.paymentInformation')</div>
        <div class="bank-details">
            <table style="width: 100%; border-collapse: collapse; margin-bottom: 10px;">
                <tr>
                    <td style="width: 33.33%; padding: 8px; vertical-align: top;">
                        <div style="background-color: #f0f8f0; border-radius: 4px; padding: 8px;">
                            <p style="margin: 2px 0;"><strong>@trans('pdfs.walletInvoice.bank'):</strong> SEB</p>
                            <p style="margin: 2px 0;"><strong>@trans('pdfs.walletInvoice.accountHolder'):</strong> DigiXpress OÜ</p>
                            <p style="margin: 2px 0;"><strong>@trans('pdfs.walletInvoice.accountNumber'):</strong> EE801010220303316229</p>
                        </div>
                    </td>
                    <td style="width: 33.33%; padding: 8px; vertical-align: top;">
                        <div style="background-color: #f0f8f0; border-radius: 4px; padding: 8px;">
                            <p style="margin: 2px 0;"><strong>@trans('pdfs.walletInvoice.bank'):</strong> LHV</p>
                            <p style="margin: 2px 0;"><strong>@trans('pdfs.walletInvoice.accountHolder'):</strong> DigiXpress OÜ</p>
                            <p style="margin: 2px 0;"><strong>@trans('pdfs.walletInvoice.accountNumber'):</strong> EE327700771010772893</p>
                        </div>
                    </td>
                    <td style="width: 33.33%; padding: 8px;"></td>
                </tr>
            </table>
            <p><strong>@trans('pdfs.walletInvoice.reference'):</strong> {{ $invoice->invoice_number }}</p>
        </div>
    </div>
    @endif

    <div class="notes-section">
        <div class="notes-title">@trans('pdfs.walletInvoice.importantNotes')</div>
        <div class="notes-content">
            <p><strong>@trans('pdfs.walletInvoice.paymentInstruction')</strong> @trans('pdfs.walletInvoice.paymentInstructionText')</p>
            <p><strong>@trans('pdfs.walletInvoice.processingTime')</strong> @trans('pdfs.walletInvoice.processingTimeText')</p>
            <p><strong>@trans('pdfs.walletInvoice.support')</strong> @trans('pdfs.walletInvoice.supportText') {{ $contact['support_email'] ?? 'Support@SafePocket.eu' }}.</p>
            <p><strong>@trans('pdfs.walletInvoice.security')</strong> @trans('pdfs.walletInvoice.securityText')</p>
        </div>
    </div>

    <div class="footer">
        <p>@trans('pdfs.walletInvoice.invoiceGenerated') {{ $company['name'] ?? 'SafePocket' }}</p>
        <p>© {{ date('Y') }} {{ $company['name'] ?? 'SafePocket' }}. @trans('pdfs.walletInvoice.copyright')</p>
    </div>
</body>
</html>

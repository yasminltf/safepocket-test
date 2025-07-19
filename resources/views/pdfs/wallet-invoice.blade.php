<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wallet Deposit Invoice - {{ $invoice->invoice_number }}</title>
    <style>
        @page {
            margin: 20mm;
            size: A4;
        }
        
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 0;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 30px;
            border-bottom: 2px solid #22D15E;
            padding-bottom: 20px;
        }
        
        .logo-section {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .logo {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #22D15E, #16A34A);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            font-weight: bold;
        }
        
        .logo-text {
            font-size: 18px;
            font-weight: bold;
            color: #22D15E;
        }
        
        .invoice-info {
            text-align: center;
        }
        
        .invoice-number {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .order-date {
            font-size: 14px;
            color: #666;
        }
        
        .company-info {
            text-align: right;
            font-size: 11px;
            line-height: 1.3;
        }
        
        .company-name {
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 5px;
        }
        
        .section {
            margin-bottom: 25px;
        }
        
        .section-title {
            font-size: 14px;
            font-weight: bold;
            color: #22D15E;
            margin-bottom: 10px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }
        
        .customer-info {
            border: 1px solid #ddd;
            padding: 20px;
            border-radius: 8px;
            background-color: #f9f9f9;
            margin-bottom: 25px;
        }
        
        .customer-title {
            font-weight: bold;
            color: #22D15E;
            margin-bottom: 15px;
            font-size: 13px;
        }
        
        .customer-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            font-size: 11px;
            line-height: 1.4;
        }
        
        .customer-details p {
            margin: 3px 0;
        }
        
        .item-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        .item-table th {
            background-color: #22D15E;
            color: white;
            padding: 10px;
            text-align: left;
            font-size: 12px;
            font-weight: bold;
        }
        
        .item-table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            font-size: 11px;
        }
        
        .item-description {
            width: 60%;
        }
        
        .item-amount {
            width: 40%;
            text-align: right;
        }
        
        .total-section {
            text-align: right;
            margin-top: 20px;
        }
        
        .total-amount {
            font-size: 18px;
            font-weight: bold;
            color: #22D15E;
            margin-bottom: 5px;
        }
        
        .total-words {
            font-size: 11px;
            color: #666;
            font-style: italic;
        }
        
        .notes-section {
            margin-top: 30px;
            padding: 15px;
            background-color: #f9f9f9;
            border-radius: 8px;
            border-left: 4px solid #22D15E;
        }
        
        .notes-title {
            font-weight: bold;
            color: #22D15E;
            margin-bottom: 10px;
        }
        
        .notes-content {
            font-size: 10px;
            line-height: 1.4;
        }
        
        .notes-content p {
            margin: 5px 0;
        }
        
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 15px;
        }
        
        .bank-info {
            background-color: #e8f5e8;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            border: 1px solid #4CAF50;
        }
        
        .bank-title {
            font-weight: bold;
            color: #2E7D32;
            margin-bottom: 10px;
        }
        
        .bank-details {
            font-size: 11px;
            line-height: 1.4;
        }
        
        .bank-details p {
            margin: 3px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo-section">
            <div class="logo">💰</div>
            <div class="logo-text">Receipt</div>
        </div>
        
        <div class="invoice-info">
            <div class="invoice-number">Invoice Number: {{ $invoice->invoice_number }}</div>
            <div class="order-date">Order Date: {{ $invoice->created_at->format('d.m.Y') }}</div>
        </div>
        
        <div class="company-info">
            <div class="company-name">{{ $company['name'] ?? 'DigiXpress OÜ' }}</div>
            <div>Reg.nr: {{ $company['registration_number'] ?? '17068120' }}</div>
            <div>{{ $company['address'] ?? 'Tedre tn 27-35, 11311, Tallinn, Estonia' }}</div>
            <div>{{ $company['website'] ?? 'SafePocket.eu' }}</div>
            <div>{{ $contact['support_phone'] ?? '+372 5550 6004' }}</div>
            <div>Beneficiary name: {{ $company['name'] ?? 'DigiXpress OÜ' }}</div>
            @if($bankAccount)
                <div>{{ $bankAccount->bank_name }} IBAN: {{ $bankAccount->iban }}</div>
            @else
                <div>SEB IBAN: EE801010220303316229</div>
                <div>LHV IBAN: EE327700771010772893</div>
            @endif
        </div>
    </div>
    
    <div style="text-align: center; margin-bottom: 20px; font-size: 11px; color: #666;">
        {{ $company['name'] ?? 'SafePocket' }} is a product of {{ $company['name'] ?? 'DigiXpress OÜ' }}, registered in Estonia
    </div>
    
    <div class="section">
        <div class="section-title">Customer Information</div>
        <div class="customer-info">
            <div class="customer-title">Customer Details</div>
            <div class="customer-details">
                <div>
                    <p><strong>Name:</strong> {{ $user->name() }}</p>
                    <p><strong>Email:</strong> {{ $user->email }}</p>
                </div>
                <div>
                    <p><strong>Phone:</strong> {{ $user->phone ?? 'N/A' }}</p>
                    <p><strong>Location:</strong> {{ $user->country ?? 'Estonia' }}</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="section">
        <div class="section-title">Deposit Details</div>
        <table class="item-table">
            <thead>
                <tr>
                    <th class="item-description">Description</th>
                    <th class="item-amount">Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="item-description">
                        <strong>Wallet Deposit</strong><br>
                        <small style="color: #666;">
                            Deposit to SafePocket wallet account<br>
                            User ID: {{ $user->id }}
                        </small>
                    </td>
                    <td class="item-amount">{{ \App\Services\InvoicePdfService::formatCurrency($invoice->amount) }}</td>
                </tr>
            </tbody>
        </table>
        
        <div class="total-section">
            <div class="total-amount">Total: {{ \App\Services\InvoicePdfService::formatCurrency($invoice->amount) }}</div>
            <div class="total-words">The total amount in words: {{ \App\Services\InvoicePdfService::numberToWords($invoice->amount) }} euros.</div>
        </div>
    </div>
    
    @if($bankAccount)
    <div class="bank-info">
        <div class="bank-title">Payment Information</div>
        <div class="bank-details">
            <p><strong>Bank:</strong> {{ $bankAccount->bank_name }}</p>
            <p><strong>Account Holder:</strong> {{ $bankAccount->account_holder_name }}</p>
            <p><strong>IBAN:</strong> {{ $bankAccount->iban }}</p>
            @if($bankAccount->bank_code)
                <p><strong>SWIFT/BIC:</strong> {{ $bankAccount->bank_code }}</p>
            @endif
            <p><strong>Reference:</strong> {{ $invoice->invoice_number }}</p>
        </div>
    </div>
    @endif
    
    <div class="notes-section">
        <div class="notes-title">Important Notes</div>
        <div class="notes-content">
            <p><strong>Payment Instruction:</strong> When making the payment, please include the invoice number in the payment description.</p>
            <p><strong>Processing Time:</strong> Your wallet will be credited within 1-2 business days after we receive your payment.</p>
            <p><strong>Support:</strong> If you have any questions about this deposit, please contact our support team at {{ $contact['support_email'] ?? 'Support@SafePocket.eu' }}.</p>
            <p><strong>Security:</strong> All deposits are processed securely and your funds will be available in your SafePocket wallet once the payment is confirmed.</p>
        </div>
    </div>
    
    <div class="footer">
        <p>This invoice was generated automatically by {{ $company['name'] ?? 'SafePocket' }}</p>
        <p>© {{ date('Y') }} {{ $company['name'] ?? 'SafePocket' }}. All rights reserved.</p>
    </div>
</body>
</html> 
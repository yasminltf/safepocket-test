<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Invoice - {{ $invoice->invoice_number }}</title>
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
            border-bottom: 2px solid #6B46C1;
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
            background: linear-gradient(135deg, #6B46C1, #9F7AEA);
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
            color: #6B46C1;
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
            color: #6B46C1;
            margin-bottom: 10px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }
        
        .parties-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 20px;
            margin-bottom: 25px;
        }
        
        .party-box {
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 8px;
            background-color: #f9f9f9;
        }
        
        .party-title {
            font-weight: bold;
            color: #6B46C1;
            margin-bottom: 10px;
            font-size: 13px;
        }
        
        .party-info {
            font-size: 11px;
            line-height: 1.4;
        }
        
        .party-info p {
            margin: 3px 0;
        }
        
        .item-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        .item-table th {
            background-color: #6B46C1;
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
            width: 50%;
        }
        
        .item-price, .item-fees, .item-total {
            width: 16.67%;
            text-align: right;
        }
        
        .total-section {
            text-align: right;
            margin-top: 20px;
        }
        
        .total-amount {
            font-size: 18px;
            font-weight: bold;
            color: #6B46C1;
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
            border-left: 4px solid #6B46C1;
        }
        
        .notes-title {
            font-weight: bold;
            color: #6B46C1;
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
            <div class="logo">🤝</div>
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
        <div class="section-title">Parties Involved</div>
        <div class="parties-grid">
            <div class="party-box">
                <div class="party-title">Client</div>
                <div class="party-info">
                    <p><strong>Name:</strong> {{ $user->name() }}</p>
                    <p><strong>Email:</strong> {{ $user->email }}</p>
                    <p><strong>Phone:</strong> {{ $user->phone ?? 'N/A' }}</p>
                    <p><strong>Location:</strong> {{ $user->country ?? 'Estonia' }}</p>
                </div>
            </div>
            
            <div class="party-box">
                <div class="party-title">Seller</div>
                <div class="party-info">
                    <p><strong>Name:</strong> {{ $transaction->seller->name() }}</p>
                    <p><strong>Email:</strong> {{ $transaction->seller->email }}</p>
                    <p><strong>User ID:</strong> {{ $transaction->seller->id }}</p>
                </div>
            </div>
            
            <div class="party-box">
                <div class="party-title">Buyer</div>
                <div class="party-info">
                    <p><strong>Name:</strong> {{ $transaction->buyer->name() }}</p>
                    <p><strong>Email:</strong> {{ $transaction->buyer->email }}</p>
                    <p><strong>User ID:</strong> {{ $transaction->buyer->id }}</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="section">
        <div class="section-title">Item and Price Breakdown</div>
        <table class="item-table">
            <thead>
                <tr>
                    <th class="item-description">Description</th>
                    <th class="item-price">Price</th>
                    <th class="item-fees">Fees</th>
                    <th class="item-total">Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="item-description">
                        <strong>{{ $transaction->product->title }}</strong><br>
                        <small style="color: #666;">
                            @if($transaction->product->condition)
                                Condition: {{ $transaction->product->condition }}
                            @endif
                            @if($transaction->product->description)
                                @php
                                    $description = $transaction->product->description;
                                    // Remove the Files: [...] part from the description
                                    $description = preg_replace('/\s*Files:\s*\[.*\]\s*$/', '', $description);
                                    $description = trim($description);
                                @endphp
                                @if($description)
                                    <br>{{ Str::limit($description, 100) }}
                                @endif
                            @endif
                        </small>
                    </td>
                    <td class="item-price">{{ \App\Services\InvoicePdfService::formatCurrency($transaction->product->price) }}</td>
                    <td class="item-fees">
                        @if($paymentBreakdown)
                            {{ \App\Services\InvoicePdfService::formatCurrency($paymentBreakdown['buyerCommission'] ?? 0) }}
                        @else
                            €0.00
                        @endif
                    </td>
                    <td class="item-total">{{ \App\Services\InvoicePdfService::formatCurrency($invoice->amount) }}</td>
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
            <p><strong>Inspection Recommendation:</strong> We strongly recommend that you inspect the product packaging before signing the delivery note/invoice. In case of visible damage to the package, do not accept it and allow it to be returned to the seller.</p>
            <p><strong>Video Recording Requirement:</strong> Please record a video while receiving and unboxing the package. Ensure that the information on the package is clearly visible in the video, holding the frame on each label for a few seconds to make the details legible.</p>
            <p><strong>Dispute Resolution:</strong> If any issues arise, you can open a dispatch case or email us at {{ $contact['support_email'] ?? 'Support@SafePocket.eu' }} with your evidence. Failure to follow these steps will release the seller from liability for any damage to the goods.</p>
        </div>
    </div>
    
    <div class="footer">
        <p>This invoice was generated automatically by {{ $company['name'] ?? 'SafePocket' }}</p>
        <p>© {{ date('Y') }} {{ $company['name'] ?? 'SafePocket' }}. All rights reserved.</p>
    </div>
</body>
</html> 
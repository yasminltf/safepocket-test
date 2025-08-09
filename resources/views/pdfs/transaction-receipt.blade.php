<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Receipt - {{ $receipt->receipt_number }}</title>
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
            border-bottom: 2px solid #10b981;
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
            background: linear-gradient(135deg, #10b981, #059669);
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
            color: #10b981;
        }
        
        .receipt-info {
            text-align: center;
        }
        
        .receipt-number {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .receipt-date {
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
            color: #10b981;
            margin-bottom: 10px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }
        
        .parties-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 25px;
        }
        
        .party-box {
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 5px;
        }
        
        .party-title {
            font-weight: bold;
            margin-bottom: 10px;
            color: #10b981;
        }
        
        .product-details {
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 25px;
        }
        
        .product-title {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .product-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 15px;
        }
        
        .payment-summary {
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 25px;
        }
        
        .payment-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }
        
        .payment-row.total {
            border-top: 2px solid #10b981;
            padding-top: 10px;
            font-weight: bold;
            font-size: 16px;
        }
        
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        
        .status-badge {
            display: inline-block;
            background-color: #10b981;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo-section">
            <div class="logo">SP</div>
            <div class="logo-text">SafePocket</div>
        </div>
        
        <div class="receipt-info">
            <div class="receipt-number">RECEIPT #{{ $receipt->receipt_number }}</div>
            <div class="receipt-date">{{ $receipt->generated_at->format('F j, Y') }}</div>
            <div class="status-badge">PAID</div>
        </div>
        
        <div class="company-info">
            <div class="company-name">{{ $company['name'] ?? 'SafePocket' }}</div>
            <div>{{ $company['address'] ?? 'Estonia' }}</div>
            <div>{{ $company['email'] ?? 'support@safepocket.eu' }}</div>
            <div>{{ $company['phone'] ?? '+372 XXX XXX' }}</div>
        </div>
    </div>

    <div class="section">
        <div class="section-title">Transaction Parties</div>
        <div class="parties-grid">
            <div class="party-box">
                <div class="party-title">Buyer</div>
                <div><strong>Name:</strong> {{ $transaction->buyer->name ?? 'N/A' }}</div>
                <div><strong>Email:</strong> {{ $transaction->buyer->email ?? 'N/A' }}</div>
                <div><strong>Phone:</strong> {{ $transaction->buyer->phoneVerification->phone_number ?? 'N/A' }}</div>
            </div>
            
            <div class="party-box">
                <div class="party-title">Seller</div>
                <div><strong>Name:</strong> {{ $transaction->seller->name ?? 'N/A' }}</div>
                <div><strong>Email:</strong> {{ $transaction->seller->email ?? 'N/A' }}</div>
                <div><strong>Phone:</strong> {{ $transaction->seller->phoneVerification->phone_number ?? 'N/A' }}</div>
            </div>
        </div>
    </div>

    <div class="section">
        <div class="section-title">Product Details</div>
        <div class="product-details">
            <div class="product-title">{{ $transaction->product->title ?? 'Product' }}</div>
            <div class="product-info">
                <div><strong>Category:</strong> {{ $transaction->product->category->name ?? 'N/A' }}</div>
                <div><strong>Transaction ID:</strong> #{{ $transaction->reference_code }}</div>
                <div><strong>Payment Method:</strong> SafePocket Wallet</div>
                <div><strong>Payment Date:</strong> {{ $receipt->generated_at->format('F j, Y \a\t g:i A') }}</div>
            </div>
            
            @if($transaction->delivery_address)
            <div style="margin-top: 15px;">
                <strong>Delivery Address:</strong><br>
                {{ $transaction->delivery_address }}
            </div>
            @endif
        </div>
    </div>

    <div class="section">
        <div class="section-title">Payment Summary</div>
        <div class="payment-summary">
            @if(isset($receipt->metadata['transaction_type']) && $receipt->metadata['transaction_type'] === 'seller_payout')
                {{-- Seller Receipt - Show seller payout breakdown --}}
                @php
                    $sellerPayout = $receipt->metadata['seller_payout'] ?? null;
                @endphp
                
                @if($sellerPayout)
                    <div class="payment-row">
                        <span>Product Price:</span>
                        <span>€{{ number_format($sellerPayout['productPrice'] ?? 0, 2) }}</span>
                    </div>
                    
                    @if(($sellerPayout['shippingCost'] ?? 0) > 0 && ($sellerPayout['shippingPaidBy'] ?? '') === 'seller')
                        <div class="payment-row">
                            <span>Shipping Cost (Paid by you):</span>
                            <span>€{{ number_format($sellerPayout['shippingCost'] ?? 0, 2) }}</span>
                        </div>
                    @endif
                    
                    @if(isset($receipt->metadata['seller_commission_deducted']) && $receipt->metadata['seller_commission_deducted'] > 0)
                        <div class="payment-row">
                            <span>Platform Fee (Deducted):</span>
                            <span>
                                @if(isset($paymentBreakdown['sellerDiscount']) && $paymentBreakdown['sellerDiscount'] > 0)
                                    <span style="text-decoration: line-through; color: #9ca3af;">-€{{ number_format($paymentBreakdown['originalSellerCommission'], 2) }}</span>
                                    <span style="margin-left: 8px;">-€{{ number_format($receipt->metadata['seller_commission_deducted'], 2) }}</span>
                                @else
                                    -€{{ number_format($receipt->metadata['seller_commission_deducted'], 2) }}
                                @endif
                            </span>
                        </div>
                    @endif
                    
                    <div class="payment-row total">
                        <span>Amount Received:</span>
                        <span>€{{ number_format($sellerPayout['sellerReceives'] ?? $receipt->amount, 2) }}</span>
                    </div>
                @else
                    <div class="payment-row total">
                        <span>Amount Received:</span>
                        <span>€{{ number_format($receipt->amount, 2) }}</span>
                    </div>
                @endif
            @else
                {{-- Buyer Receipt - Show buyer payment breakdown --}}
                @if($paymentBreakdown)
                    <div class="payment-row">
                        <span>Product Price:</span>
                        <span>€{{ number_format($paymentBreakdown['productPrice'] ?? 0, 2) }}</span>
                    </div>
                    
                    @if(($paymentBreakdown['shippingCost'] ?? 0) > 0)
                    <div class="payment-row">
                        <span>Shipping Cost:</span>
                        <span>€{{ number_format($paymentBreakdown['shippingCost'] ?? 0, 2) }}</span>
                    </div>
                    @endif
                    
                    @if(isset($paymentBreakdown['originalBuyerCommission']) && $paymentBreakdown['originalBuyerCommission'] > 0 || ($paymentBreakdown['buyerCommission'] ?? 0) > 0)
                    <div class="payment-row">
                        <span>Service Fee:</span>
                        <span>
                            @if(isset($paymentBreakdown['buyerDiscount']) && $paymentBreakdown['buyerDiscount'] > 0)
                                <span style="text-decoration: line-through; color: #9ca3af;">€{{ number_format($paymentBreakdown['originalBuyerCommission'], 2) }}</span>
                                <span style="margin-left: 8px;">€{{ number_format($paymentBreakdown['buyerCommission'] ?? 0, 2) }}</span>
                            @else
                                €{{ number_format($paymentBreakdown['buyerCommission'] ?? 0, 2) }}
                            @endif
                        </span>
                    </div>
                    @endif
                    
                    <div class="payment-row total">
                        <span>Total Amount:</span>
                        <span>€{{ number_format($paymentBreakdown['total'] ?? $receipt->amount, 2) }}</span>
                    </div>
                @else
                    <div class="payment-row total">
                        <span>Total Amount:</span>
                        <span>€{{ number_format($receipt->amount, 2) }}</span>
                    </div>
                @endif
            @endif
        </div>
    </div>

    <div class="section">
        <div class="section-title">Payment Details</div>
        <div style="border: 1px solid #ddd; padding: 15px; border-radius: 5px;">
            <div><strong>Receipt Number:</strong> {{ $receipt->receipt_number }}</div>
            <div><strong>Wallet Transaction ID:</strong> #{{ $walletTransaction->id }}</div>
            <div><strong>Payment Method:</strong> SafePocket Wallet</div>
            <div><strong>Payment Status:</strong> Completed</div>
            <div><strong>Processed At:</strong> {{ $walletTransaction->processed_at->format('F j, Y \a\t g:i A') }}</div>
        </div>
    </div>

    <div class="footer">
        <p>This is an official receipt from SafePocket. Please keep this document for your records.</p>
        <p>For any questions, please contact us at {{ $contact['email'] ?? 'support@safepocket.eu' }}</p>
        <p>Thank you for using SafePocket!</p>
    </div>
</body>
</html> 
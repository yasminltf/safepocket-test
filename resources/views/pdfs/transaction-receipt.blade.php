<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@trans('pdfs.transactionReceipt.title') - {{ $receipt->receipt_number }}</title>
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

        .receipt-info {
            text-align: center;
        }

        .receipt-number {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 3px;
        }

        .receipt-date {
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

        .parties-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 15px;
            margin-bottom: 18px;
        }

        .party-box {
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 5px;
            background-color: #f9f9f9;
        }

        .party-title {
            font-weight: bold;
            margin-bottom: 6px;
            color: #10b981;
            font-size: 11px;
        }

        .party-info {
            font-size: 9px;
            line-height: 1.3;
        }

        .party-info div {
            margin: 2px 0;
        }

        .product-details {
            border: 1px solid #ddd;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 18px;
            background-color: #f9f9f9;
        }

        .product-title {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .product-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            margin-bottom: 10px;
            font-size: 9px;
        }

        .payment-summary {
            border: 1px solid #ddd;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 18px;
            background-color: #f9f9f9;
        }

        .payment-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 6px;
            font-size: 9px;
        }

        .payment-row.total {
            border-top: 2px solid #10b981;
            padding-top: 8px;
            font-weight: bold;
            font-size: 14px;
        }

        .footer {
            margin-top: 25px;
            text-align: center;
            font-size: 8px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 12px;
        }

        .status-badge {
            display: inline-block;
            background-color: #10b981;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
        }

        .payment-details {
            border: 1px solid #ddd;
            padding: 12px;
            border-radius: 5px;
            background-color: #f9f9f9;
            font-size: 9px;
        }

        .payment-details div {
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
                <div class="party-title">{{ $transaction->transaction_type === 'service' ? 'Client' : 'Buyer' }}</div>
                <div class="party-info">
                    <div><strong>Name:</strong> {{ $transaction->buyer->name ?? 'N/A' }}</div>
                    <div><strong>Email:</strong> {{ $transaction->buyer->email ?? 'N/A' }}</div>
                    <div><strong>ID:</strong> {{ \App\Services\InvoicePdfService::formatUserId($transaction->buyer->id) ?? 'N/A' }}</div>
                </div>
            </div>

            <div class="party-box">
                <div class="party-title">{{ $transaction->transaction_type === 'service' ? 'ServiceProvider' : 'Seller' }}</div>
                <div class="party-info">
                    <div><strong>Name:</strong> {{ $transaction->seller->name ?? 'N/A' }}</div>
                    <div><strong>Email:</strong> {{ $transaction->seller->email ?? 'N/A' }}</div>
                    <div><strong>ID:</strong> {{ \App\Services\InvoicePdfService::formatUserId($transaction->seller->id) ?? 'N/A' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="section">
        <div class="section-title">@trans($transaction->transaction_type === 'service' ? 'pdfs.transactionReceipt.serviceDetails' : 'pdfs.transactionReceipt.productDetails')</div>
        <div class="product-details">
            <div class="product-title">{{ $transaction->product->title ?? 'Product' }}</div>
            <div class="product-info">
                <div><strong>@trans('pdfs.transactionReceipt.category'):</strong> {{ $transaction->product->category->name ?? 'N/A' }}</div>
                <div><strong>@trans('pdfs.transactionReceipt.transactionId'):</strong> #{{ $transaction->reference_code }}</div>
                <div><strong>@trans('pdfs.transactionReceipt.paymentMethod'):</strong> SafePocket Wallet</div>
                <div><strong>@trans('pdfs.transactionReceipt.paymentDate'):</strong> {{ $receipt->generated_at->format('F j, Y \a\t g:i A') }}</div>
            </div>

            @if($transaction->delivery_address && $transaction->transaction_type !== 'service')
            <div style="margin-top: 10px; font-size: 9px;">
                <strong>@trans('pdfs.transactionReceipt.deliveryAddress'):</strong><br>
                {{ $transaction->delivery_address }}
            </div>
            @endif
        </div>
    </div>

    <div class="section">
        <div class="section-title">@trans('pdfs.transactionReceipt.paymentSummary')</div>
        <div class="payment-summary">
            @if(isset($receipt->metadata['transaction_type']) && $receipt->metadata['transaction_type'] === 'seller_payout')
                {{-- Seller Receipt - Show seller payout breakdown --}}
                @php
                    $sellerPayout = $receipt->metadata['seller_payout'] ?? null;
                @endphp

                @if($sellerPayout)
                    <div class="payment-row">
                        <span>@trans($transaction->transaction_type === 'service' ? 'pdfs.transactionReceipt.servicePrice' : 'pdfs.transactionReceipt.productPrice'):</span>
                        <span>€{{ number_format($sellerPayout['productPrice'] ?? 0, 2) }}</span>
                    </div>

                    @if(($sellerPayout['shippingCost'] ?? 0) > 0 && ($sellerPayout['shippingPaidBy'] ?? '') === 'seller' && $transaction->transaction_type !== 'service')
                        <div class="payment-row">
                            <span>@trans('pdfs.transactionReceipt.shippingCostPaidByYou'):</span>
                            <span>€{{ number_format($sellerPayout['shippingCost'] ?? 0, 2) }}</span>
                        </div>
                    @endif

                    @if(isset($receipt->metadata['seller_commission_deducted']) && $receipt->metadata['seller_commission_deducted'] > 0)
                        <div class="payment-row">
                            <span>@trans('pdfs.transactionReceipt.platformFeeDeducted'):</span>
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
                        <span>@trans('pdfs.transactionReceipt.amountReceived'):</span>
                        <span>€{{ number_format($sellerPayout['sellerReceives'] ?? $receipt->amount, 2) }}</span>
                    </div>
                @else
                    <div class="payment-row total">
                        <span>@trans('pdfs.transactionReceipt.amountReceived'):</span>
                        <span>€{{ number_format($receipt->amount, 2) }}</span>
                    </div>
                @endif
            @else
                {{-- Buyer Receipt - Show buyer payment breakdown --}}
                @if($paymentBreakdown)
                    <div class="payment-row">
                        <span>@trans('pdfs.transactionReceipt.productPrice'):</span>
                        <span>€{{ number_format($paymentBreakdown['productPrice'] ?? 0, 2) }}</span>
                    </div>

                    @if(($paymentBreakdown['shippingCost'] ?? 0) > 0 && $transaction->transaction_type !== 'service')
                    <div class="payment-row">
                        <span>@trans('pdfs.transactionReceipt.shippingCost'):</span>
                        <span>€{{ number_format($paymentBreakdown['shippingCost'] ?? 0, 2) }}</span>
                    </div>
                    @endif

                    @if(isset($paymentBreakdown['originalBuyerCommission']) && $paymentBreakdown['originalBuyerCommission'] > 0 || ($paymentBreakdown['buyerCommission'] ?? 0) > 0)
                    <div class="payment-row">
                        <span>@trans('pdfs.transactionReceipt.serviceFee'):</span>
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
                        <span>@trans('pdfs.transactionReceipt.totalAmount'):</span>
                        <span>€{{ number_format($paymentBreakdown['total'] ?? $receipt->amount, 2) }}</span>
                    </div>
                @else
                    <div class="payment-row total">
                        <span>@trans('pdfs.transactionReceipt.totalAmount'):</span>
                        <span>€{{ number_format($receipt->amount, 2) }}</span>
                    </div>
                @endif
            @endif
        </div>
    </div>

    <div class="section">
        <div class="section-title">@trans('pdfs.transactionReceipt.paymentDetails')</div>
        <div class="payment-details">
            <div><strong>@trans('pdfs.transactionReceipt.receiptNumber'):</strong> {{ $receipt->receipt_number }}</div>
            <div><strong>@trans('pdfs.transactionReceipt.walletTransactionId'):</strong> #{{ $walletTransaction->id }}</div>
            <div><strong>@trans('pdfs.transactionReceipt.paymentMethod'):</strong> SafePocket Wallet</div>
            <div><strong>@trans('pdfs.transactionReceipt.paymentStatus'):</strong> @trans('pdfs.transactionReceipt.completed')</div>
            <div><strong>@trans('pdfs.transactionReceipt.processedAt'):</strong> {{ $walletTransaction->processed_at->format('F j, Y \a\t g:i A') }}</div>
        </div>
    </div>

    <div class="footer">
        <p>@trans('pdfs.transactionReceipt.footerMessage')</p>
        <p>@trans('pdfs.transactionReceipt.footerContact') {{ $contact['email'] ?? 'support@safepocket.eu' }}</p>
        <p>@trans('pdfs.transactionReceipt.footerThankYou')</p>
    </div>
</body>
</html>

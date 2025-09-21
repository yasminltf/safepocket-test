<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@trans('emails.sellerReceipt.subject')</title>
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
            background-color: #2ecc71;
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
        .receipt-box {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #2ecc71;
        }
        .amount {
            font-size: 24px;
            font-weight: bold;
            color: #2ecc71;
            text-align: center;
            margin: 15px 0;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            margin: 10px 0;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        .detail-label {
            font-weight: bold;
            color: #666;
        }
        .detail-value {
            color: #333;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            color: #666;
            font-size: 14px;
        }
        .success-icon {
            font-size: 48px;
            color: #2ecc71;
            text-align: center;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <img src="https://safepocket.eu/images/logo.svg" alt="@trans('emails.common.logoAlt')" style="width: 56px; height: 65px;">

        <h1>💰 @trans('emails.sellerReceipt.title')</h1>
        <p>@trans('emails.sellerReceipt.subtitle')</p>
    </div>

    <div class="content">
        <div class="success-icon">✅</div>
        
        <p>@trans('emails.sellerReceipt.greeting', ['name' => $user->name])</p>
        
        <p>@trans('emails.sellerReceipt.message')</p>

        <div class="receipt-box">
            <h3 style="margin-top: 0; color: #2ecc71;">💳 @trans('emails.sellerReceipt.paymentDetails')</h3>
            
            <div class="amount">€{{ number_format($receipt->amount, 2) }}</div>
            
            <div class="detail-row">
                <span class="detail-label">@trans('emails.sellerReceipt.receiptNumber'):</span>
                <span class="detail-value">{{ $receipt->receipt_number }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">@trans('emails.sellerReceipt.transaction'):</span>
                <span class="detail-value">#{{ $transaction->reference_code }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">@trans('emails.sellerReceipt.product'):</span>
                <span class="detail-value">{{ $transaction->product->title }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">@trans('emails.sellerReceipt.buyer'):</span>
                <span class="detail-value">{{ $receipt->metadata['buyer_name'] ?? 'N/A' }}</span>
            </div>
            
            @if(isset($receipt->metadata['seller_payout']))
                @php
                    $payout = $receipt->metadata['seller_payout'];
                @endphp
                
                <div class="detail-row">
                    <span class="detail-label">@trans('emails.sellerReceipt.productPrice'):</span>
                    <span class="detail-value">€{{ number_format($payout['productPrice'], 2) }}</span>
                </div>
                
                @if($payout['shippingCost'] > 0)
                    <div class="detail-row">
                        <span class="detail-label">@trans('emails.sellerReceipt.shippingCost'):</span>
                        <span class="detail-value">
                            €{{ number_format($payout['shippingCost'], 2) }}
                            @if($payout['shippingPaidBy'] === 'buyer')
                                <small style="color: #2ecc71;">(@trans('emails.sellerReceipt.reimbursedByBuyer'))</small>
                            @else
                                <small style="color: #e74c3c;">(@trans('emails.sellerReceipt.paidByYou'))</small>
                            @endif
                        </span>
                    </div>
                @endif
                
                @if(isset($receipt->metadata['seller_commission_deducted']) && $receipt->metadata['seller_commission_deducted'] > 0)
                    <div class="detail-row">
                        <span class="detail-label">@trans('emails.sellerReceipt.platformFee'):</span>
                        <span class="detail-value" style="color: #e74c3c;">
                            -€{{ number_format($receipt->metadata['seller_commission_deducted'], 2) }}
                            <small style="color: #e74c3c;">(@trans('emails.sellerReceipt.deductedFromPayment'))</small>
                        </span>
                    </div>
                @endif
            @endif
            
            <div class="detail-row">
                <span class="detail-label">@trans('emails.sellerReceipt.paymentDate'):</span>
                <span class="detail-value">{{ $receipt->generated_at->format('F j, Y \a\t g:i A') }}</span>
            </div>
        </div>

        <p>@trans('emails.sellerReceipt.walletMessage')</p>

        <p style="background-color: #e8f5e8; padding: 15px; border-radius: 8px; border-left: 4px solid #2ecc71;">
            <strong>📋 @trans('emails.sellerReceipt.nextSteps'):</strong><br>
            • @trans('emails.sellerReceipt.step1')<br>
            • @trans('emails.sellerReceipt.step2')<br>
            • @trans('emails.sellerReceipt.step3')<br>
            • @trans('emails.sellerReceipt.step4')
        </p>

        <div class="footer">
            <p>@trans('emails.sellerReceipt.thankYou')</p>
            <p>@trans('emails.common.automatedMessage')</p>
            <p>@trans('emails.common.contactSupport')</p>
        </div>
    </div>
</body>
</html> 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Item Shipped - SafePocket</title>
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
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #22D15E 0%, #1aad4a 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: bold;
        }
        .header p {
            margin: 10px 0 0 0;
            font-size: 16px;
            opacity: 0.9;
        }
        .content {
            padding: 30px 20px;
        }
        .shipping-icon {
            text-align: center;
            font-size: 48px;
            margin: 20px 0;
        }
        .transaction-details {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            border-left: 4px solid #22D15E;
        }
        .transaction-details h3 {
            margin-top: 0;
            color: #22D15E;
            font-size: 18px;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            margin: 10px 0;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            font-weight: bold;
            color: #666;
        }
        .detail-value {
            color: #333;
        }
        .tracking-info {
            background-color: #e8f5e8;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            border-left: 4px solid #22D15E;
        }
        .tracking-info h3 {
            margin-top: 0;
            color: #22D15E;
        }
        .action-buttons {
            text-align: center;
            margin: 30px 0;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background-color: #22D15E;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            margin: 0 10px;
            transition: background-color 0.3s;
        }
        .btn:hover {
            background-color: #1aad4a;
        }
        .btn-secondary {
            background-color: #6c757d;
        }
        .btn-secondary:hover {
            background-color: #5a6268;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            color: #666;
            font-size: 14px;
        }
        .important-note {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 6px;
            padding: 15px;
            margin: 20px 0;
        }
        .important-note h4 {
            margin-top: 0;
            color: #856404;
        }
        .receipt-info {
            background-color: #d1ecf1;
            border: 1px solid #bee5eb;
            border-radius: 6px;
            padding: 15px;
            margin: 20px 0;
        }
        .receipt-info h4 {
            margin-top: 0;
            color: #0c5460;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🚚 Your Item Has Been Shipped!</h1>
            <p>Great news! The seller has shipped your item and provided tracking information.</p>
        </div>

        <div class="content">
            <div class="shipping-icon">📦</div>
            
            <p>Dear {{ $buyer->name }},</p>
            
            <p>We're excited to let you know that <strong>{{ $seller->name }}</strong> has successfully shipped your item for transaction <strong>#{{ $transaction->reference_code }}</strong>.</p>

            <div class="transaction-details">
                <h3>📋 Transaction Details</h3>
                
                <div class="detail-row">
                    <span class="detail-label">Transaction ID:</span>
                    <span class="detail-value">#{{ $transaction->reference_code }}</span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Product:</span>
                    <span class="detail-value">{{ $transaction->product->title }}</span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Seller:</span>
                    <span class="detail-value">{{ $seller->name }}</span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Shipped Date:</span>
                    <span class="detail-value">{{ $shipping->shipped_at->format('F j, Y \a\t g:i A') }}</span>
                </div>
            </div>

            @if($shipping->tracking_code)
            <div class="tracking-info">
                <h3>📮 Tracking Information</h3>
                
                <div class="detail-row">
                    <span class="detail-label">Tracking Code:</span>
                    <span class="detail-value"><strong>{{ $shipping->tracking_code }}</strong></span>
                </div>
                
                @if($shipping->website)
                <div class="detail-row">
                    <span class="detail-label">Tracking Website:</span>
                    <span class="detail-value">
                        <a href="{{ $shipping->website }}" target="_blank" style="color: #22D15E;">{{ $shipping->website }}</a>
                    </span>
                </div>
                @endif
                
                @if($shipping->description)
                <div class="detail-row">
                    <span class="detail-label">Additional Notes:</span>
                    <span class="detail-value">{{ $shipping->description }}</span>
                </div>
                @endif
            </div>
            @endif

            @if($shipping->receipt_path)
            <div class="receipt-info">
                <h3>🧾 Shipping Receipt</h3>
                <p>The shipping receipt has been attached to this email. This document confirms that your item has been properly shipped and can be used for tracking purposes.</p>
            </div>
            @endif

            <div class="important-note">
                <h4>⚠️ Important Safety Instructions</h4>
                <p><strong>Please make sure to carefully inspect the package before accepting it from the courier. If the package appears damaged or shows signs of impact, do not accept it.</strong></p>
                
                <p><strong>When receiving the package, we strongly recommend recording a video that clearly shows:</strong></p>
                <ul style="margin: 10px 0; padding-left: 20px;">
                    <li>The shipping label and package condition</li>
                    <li>The time of delivery</li>
                    <li>The complete unpacking process</li>
                </ul>
                
                <p><strong>This documentation will serve as essential evidence in case of any dispute. If no video is provided, SafePocket may not be able to assist, and the risk will lie with the buyer.</strong></p>
                
                <p>After recording the video and verifying the item matches the description, please confirm receipt in your SafePocket account within the specified timeframe.</p>
            </div>

            <div class="action-buttons">
                <a href="{{ route('transaction.show', $transaction->reference_code) }}" class="btn">
                    View Transaction
                </a>
                <a href="{{ route('chat.index') }}" class="btn btn-secondary">
                    Contact Seller
                </a>
            </div>

            <p>You can track your package using the tracking information provided above. If you have any questions or concerns, please don't hesitate to contact the seller through the SafePocket chat system.</p>
            
            <p>Thank you for using SafePocket!</p>
        </div>

        <div class="footer">
            <p>This is an automated email from SafePocket. Please do not reply to this message.</p>
            <p>If you have any questions, please contact our support team.</p>
            <p>&copy; {{ date('Y') }} SafePocket. All rights reserved.</p>
        </div>
    </div>
</body>
</html> 
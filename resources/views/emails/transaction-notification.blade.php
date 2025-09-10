<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Notification</title>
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
            border-bottom: 2px solid #22D15E;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #22D15E;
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
        .transaction-details {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #22D15E;
        }
        .transaction-details h3 {
            margin-top: 0;
            color: #22D15E;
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
        .payment-info {
            background-color: #fff3cd;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #ffc107;
            text-align: center;
        }
        .payment-info p {
            margin: 10px 0;
            color: #856404;
        }
        .action-buttons {
            text-align: center;
            margin: 30px 0;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            margin: 0 10px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            font-size: 16px;
        }
        .btn-primary {
            background-color: #22D15E;
            color: white;
        }
        .btn-danger {
            background-color: #dc3545;
            color: white;
        }
        .footer {
            text-align: center;
            font-size: 0.9em;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 20px;
            margin-top: 30px;
        }
        .reference-code {
            background-color: #fff3cd;
            padding: 10px;
            border-radius: 6px;
            text-align: center;
            font-family: monospace;
            font-size: 1.2em;
            font-weight: bold;
            color: #856404;
            margin: 15px 0;
        }
        .file-preview {
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 10px;
            background: white;
            min-width: 120px;
            text-align: center;
            margin: 5px;
            display: inline-block;
        }
        .file-preview img {
            max-width: 100px;
            max-height: 100px;
            object-fit: cover;
            border-radius: 4px;
            margin-bottom: 5px;
        }
        .file-icon {
            width: 60px;
            height: 60px;
            background: #f0f0f0;
            border-radius: 4px;
            margin: 0 auto 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #666;
        }
        .file-name {
            font-size: 12px;
            color: #666;
            word-break: break-word;
            margin-bottom: 2px;
        }
        .file-size {
            font-size: 10px;
            color: #999;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="https://safepocket.eu/images/logo.svg" alt="SafePocket Logo" style="width: 56px; height: 65px;">
            <h1>SafePocket</h1>
            <h2>Transaction Notification</h2>
        </div>
        
        <div class="content">
            <p>Dear {{ $recipient->name() }},</p>
            
            @if($notificationType === 'service_request')
                @if($transaction->transaction_type === 'service')
                    @php
                        $creatorRole = $transaction->buyer_id === $creator->id ? 'client' : 'service provider';
                        $recipientRole = $transaction->buyer_id === $recipient->id ? 'client' : 'service provider';
                    @endphp
                    @if($creatorRole === 'client')
                        <p><strong>{{ $creator->name() }}</strong> wants to hire you for the following service. Please confirm if you want to proceed:</p>
                    @else
                        <p><strong>{{ $creator->name() }}</strong> wants to provide the following service for you. Please confirm if you want to proceed:</p>
                    @endif
                @endif
            @elseif($notificationType === 'service_completed')
                <p><strong>{{ $creator->name() }}</strong> has marked the service as completed for the following transaction. Please review the work and confirm if you're satisfied:</p>
            @elseif($notificationType === 'service_delivery_confirmed')
                <p><strong>{{ $creator->name() }}</strong> has confirmed the service delivery for the following transaction. Payment will be released to your wallet:</p>
            @elseif($notificationType === 'buy_request')
                <p><strong>{{ $creator->name() }}</strong> has sent you a buy request for the following transaction. Please confirm if you want to proceed:</p>
            @elseif($notificationType === 'sell_request')
                <p><strong>{{ $creator->name() }}</strong> has sent you a sell request for the following transaction. Please confirm if you want to proceed:</p>
            @elseif($notificationType === 'public_join')
                @php
                    $joinerRole = $transaction->buyer_id === $creator->id ? 'buyer' : 'seller';
                    $recipientRole = $transaction->buyer_id === $recipient->id ? 'buyer' : 'seller';
                @endphp
                
                @if($joinerRole === 'seller' && $recipientRole === 'buyer')
                    <p>Great news! <strong>{{ $creator->name() }}</strong> has joined your public transaction as seller. Please make payment to proceed with the transaction:</p>
                @elseif($joinerRole === 'buyer' && $recipientRole === 'seller')
                    <p>Great news! <strong>{{ $creator->name() }}</strong> has joined your public transaction as buyer. The transaction is now active and waiting for payment:</p>
                @else
                    <p>Great news! <strong>{{ $creator->name() }}</strong> has joined your public transaction. The transaction is now confirmed and ready to proceed:</p>
                @endif
            @else
                <p><strong>{{ $creator->name() }}</strong> has created a new transaction with you:</p>
            @endif
            
            <div class="reference-code">
                Transaction #{{ $transaction->reference_code }}
            </div>
            
            <div class="transaction-details">
                <h3>{{ $transaction->transaction_type === 'service' ? 'Service Details' : 'Transaction Details' }}</h3>
                
                @if($transaction->transaction_type === 'service')
                    <p><strong>Service:</strong> {{ $transaction->product->title }}</p>
                    <p><strong>Category:</strong> {{ $transaction->product->category->name }}</p>
                    <p><strong>Created by:</strong> {{ $creator->name() }}</p>
                    <p><strong>Created at:</strong> {{ $transaction->created_at ? $transaction->created_at->format('F j, Y \a\t g:i A') : 'N/A' }}</p>
                    <p><strong>Client:</strong> {{ $transaction->buyer->name() }}</p>
                    <p><strong>Service Provider:</strong> {{ $transaction->seller->name() }}</p>

                    @if($transaction->service_start_date)
                        <p><strong>Start Date:</strong> {{ \Carbon\Carbon::parse($transaction->service_start_date)->format('F j, Y') }}</p>
                    @endif
                    
                    @if($transaction->service_deadline)
                        <p><strong>Deadline:</strong> {{ \Carbon\Carbon::parse($transaction->service_deadline)->format('F j, Y') }}</p>
                    @endif
                @else
                    <p><strong>Product:</strong> {{ $transaction->product->title }}</p>
                    <p><strong>Category:</strong> {{ $transaction->product->category->name }}</p>
                    <p><strong>Condition:</strong> {{ ucfirst($transaction->product->condition) }}</p>
                    <p><strong>Created by:</strong> {{ $creator->name() }}</p>
                    <p><strong>Created at:</strong> {{ $transaction->created_at ? $transaction->created_at->format('F j, Y \a\t g:i A') : 'N/A' }}</p>
                    <p><strong>Buyer:</strong> {{ $transaction->buyer->name() }}</p>
                    <p><strong>Seller:</strong> {{ $transaction->seller->name() }}</p>
                @endif
                
                <div class="amount">
                    {{ $transaction->transaction_type === 'service' ? 'Service Price:' : 'Amount:' }} €{{ number_format($transaction->product->price, 2) }}
                </div>
                
                @if($description)
                    <div style="margin: 15px 0; padding: 15px; background-color: #f8f9fa; border-radius: 8px; border-left: 4px solid #22D15E;">
                        <h4 style="margin-top: 0; color: #22D15E;">
                            {{ $transaction->transaction_type === 'service' ? ($lang['serviceDescription'] ?? 'Service Description') : ($lang['transactionDescription'] ?? 'Transaction Description') }}
                        </h4>
                        <p style="margin: 0; white-space: pre-wrap;">{{ $description }}</p>
                    </div>
                @endif
                
                @if($transaction->transaction_type === 'service' && $transaction->service_details)
                    <div style="margin: 15px 0; padding: 15px; background-color: #f0f8ff; border-radius: 8px; border-left: 4px solid #007bff;">
                        <h4 style="margin-top: 0; color: #007bff;">{{ $lang['serviceRequirements'] ?? 'Service Requirements' }}</h4>
                        <p style="margin: 0; white-space: pre-wrap;">{{ $transaction->service_details }}</p>
                    </div>
                @endif
                
                @if(!empty($files))
                    <div style="margin: 15px 0; padding: 15px; background-color: #f8f9fa; border-radius: 8px; border-left: 4px solid #007bff;">
                        <h4 style="margin-top: 0; color: #007bff;">{{ $lang['attachedFiles'] ?? 'Attached Files' }}</h4>
                        <p style="margin: 0 0 10px 0; color: #666; font-size: 14px;">The following files have been attached to this email:</p>
                        <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                            @foreach($files as $file)
                                @php
                                    $fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);
                                    $isImage = in_array(strtolower($fileExtension), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                @endphp
                                
                                <div class="file-info" style="border: 1px solid #ddd; border-radius: 6px; padding: 10px; background: white; min-width: 120px; text-align: center; margin: 5px; display: inline-block;">
                                    <div style="width: 60px; height: 60px; background: #f0f0f0; border-radius: 4px; margin: 0 auto 5px; display: flex; align-items: center; justify-content: center; font-size: 24px; color: #666;">
                                        @if($isImage)
                                            🖼️
                                        @else
                                            📄
                                        @endif
                                    </div>
                                    <div class="file-name" style="font-size: 12px; color: #666; word-break: break-word; margin-bottom: 2px;">
                                        {{ $file['name'] }}
                                    </div>
                                    <div class="file-size" style="font-size: 10px; color: #999;">
                                        {{ number_format($file['size'] / 1024, 1) }} {{ $lang['fileSize'] ?? 'KB' }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
                
                @if($transaction->delivery_address)
                    <p><strong>Delivery Address:</strong> {{ $transaction->delivery_address }}</p>
                @endif
                
                @if($notificationType !== 'public_join' && $transaction->confirmation_deadline)
                    <p><strong>Confirmation Deadline:</strong> {{ $transaction->confirmation_deadline->format('F j, Y \a\t g:i A') }}</p>
                @endif
            </div>
            
            @if($notificationType === 'public_join')
                {{-- For public transaction joins, show different content based on who joined --}}
                @php
                    $joinerRole = $transaction->buyer_id === $creator->id ? 'buyer' : 'seller';
                    $recipientRole = $transaction->buyer_id === $recipient->id ? 'buyer' : 'seller';
                @endphp
                
                @if($joinerRole === 'seller' && $recipientRole === 'buyer')
                    {{-- Seller joined, recipient is buyer - show payment deadline --}}
                    @if($transaction->payment_deadline)
                        <div class="payment-info">
                            <p><strong>Payment Required:</strong> You have until <strong>{{ $transaction->payment_deadline->format('F j, Y \a\t g:i A') }}</strong> to complete payment.</p>
                            <p>Time remaining: <strong>{{ $transaction->payment_deadline->diffForHumans() }}</strong></p>
                        </div>
                    @endif
                    
                    <div class="action-buttons">
                        <a href="{{ route('transaction.show', $transaction->reference_code) }}" class="btn btn-primary">Make Payment</a>
                    </div>
                @elseif($joinerRole === 'buyer' && $recipientRole === 'seller')
                    {{-- Buyer joined, recipient is seller - no action needed, just view --}}
                    <div class="action-buttons">
                        <a href="{{ route('transaction.show', $transaction->reference_code) }}" class="btn btn-primary">View Transaction</a>
                    </div>
                @else
                    {{-- Default case --}}
                    <div class="action-buttons">
                        <a href="{{ route('transaction.show', $transaction->reference_code) }}" class="btn btn-primary">View Transaction</a>
                    </div>
                @endif
            @else
                {{-- Original buttons for other notification types --}}
                <div class="action-buttons">
                    <a href="{{ route('transaction.show', $transaction->reference_code) }}" class="btn btn-primary">Confirm Transaction</a>
                    <a href="{{ route('transaction.show', $transaction->reference_code) }}?action=report" class="btn btn-danger">Report Issue</a>
                </div>
            @endif
            
            <p>Please review the transaction details and take appropriate action. If you have any questions or concerns, please contact our support team.</p>
            
            <p>Best regards,<br>
            The SafePocket Team</p>
        </div>
        
        <div class="footer">
            <p>This is an automated email. Please do not reply to this email.</p>
            <p>© {{ date('Y') }} SafePocket. All rights reserved.</p>
        </div>
    </div>
</body>
</html> 
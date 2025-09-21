<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@trans('emails.disputeClosed.subject')</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        .content {
            padding: 30px;
        }
        .greeting {
            font-size: 18px;
            margin-bottom: 20px;
            color: #2c3e50;
        }
        .dispute-info {
            background-color: #f8f9fa;
            border-left: 4px solid #28a745;
            padding: 20px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .dispute-info h3 {
            margin: 0 0 10px 0;
            color: #28a745;
            font-size: 16px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin: 8px 0;
            padding: 4px 0;
        }
        .info-label {
            font-weight: 600;
            color: #495057;
        }
        .info-value {
            color: #6c757d;
        }
        .admin-section {
            background-color: #e8f5e8;
            border: 1px solid #c3e6c3;
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
        }
        .admin-section h3 {
            margin: 0 0 15px 0;
            color: #155724;
            font-size: 16px;
        }
        .admin-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .admin-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: #28a745;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 18px;
        }
        .admin-details h4 {
            margin: 0 0 5px 0;
            color: #2c3e50;
        }
        .admin-details p {
            margin: 0;
            color: #6c757d;
            font-size: 14px;
        }
        .reason-section {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
        }
        .reason-section h3 {
            margin: 0 0 10px 0;
            color: #856404;
            font-size: 16px;
        }
        .reason-text {
            color: #856404;
            font-style: italic;
            line-height: 1.5;
        }
        .status-section {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
        }
        .status-section h3 {
            margin: 0 0 15px 0;
            color: #155724;
            font-size: 16px;
        }
        .status-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .status-icon {
            font-size: 24px;
        }
        .status-text {
            color: #155724;
            font-weight: 600;
        }
        .next-steps {
            background-color: #e8f5e8;
            border: 1px solid #c3e6c3;
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
        }
        .next-steps h3 {
            margin: 0 0 15px 0;
            color: #155724;
            font-size: 16px;
        }
        .next-steps ul {
            margin: 0;
            padding-left: 20px;
        }
        .next-steps li {
            margin: 8px 0;
            color: #155724;
        }
        .button-container {
            text-align: center;
            margin: 30px 0;
        }
        .button {
            display: inline-block;
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        .button:hover {
            background: linear-gradient(135deg, #0056b3 0%, #004085 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
        }
        .footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            border-top: 1px solid #dee2e6;
        }
        .footer p {
            margin: 5px 0;
            color: #6c757d;
            font-size: 14px;
        }
        .footer a {
            color: #007bff;
            text-decoration: none;
        }
        .footer a:hover {
            text-decoration: underline;
        }
        .success {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 15px;
            border-radius: 4px;
            margin: 20px 0;
        }
        .success strong {
            color: #155724;
        }
        @media (max-width: 600px) {
            .container {
                margin: 0;
                border-radius: 0;
            }
            .content {
                padding: 20px;
            }
            .admin-info {
                flex-direction: column;
                text-align: center;
            }
            .info-row {
                flex-direction: column;
                gap: 5px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>@trans('emails.disputeClosed.title')</h1>
        </div>
        
        <div class="content">
            <div class="greeting">
                @trans('emails.disputeClosed.greeting', ['name' => $user->name()])
            </div>
            
            <p>@trans('emails.disputeClosed.message')</p>
            
            <div class="success">
                <strong>@trans('emails.disputeClosed.goodNews')</strong> @trans('emails.disputeClosed.goodNewsMessage')
            </div>
            
            <div class="dispute-info">
                <h3>@trans('emails.disputeClosed.transactionDetails')</h3>
                <div class="info-row">
                    <span class="info-label">@trans('emails.disputeClosed.transactionId'):</span>
                    <span class="info-value">#{{ $transaction->reference_code }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">@trans('emails.disputeClosed.productService'):</span>
                    <span class="info-value">{{ $transaction->product?->title ?? 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">@trans('emails.disputeClosed.amount'):</span>
                    <span class="info-value">${{ number_format($transaction->product?->price ?? $transaction->price ?? 0, 2) }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">@trans('emails.disputeClosed.disputeId'):</span>
                    <span class="info-value">#{{ $dispute->id }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">@trans('emails.disputeClosed.closed'):</span>
                    <span class="info-value">{{ $dispute->updated_at->format('M d, Y \a\t g:i A') }}</span>
                </div>
            </div>
            
            <div class="admin-section">
                <h3>@trans('emails.disputeClosed.closedByAgent')</h3>
                <div class="admin-info">
                    <div class="admin-avatar">
                        {{ strtoupper(substr($admin->name(), 0, 1)) }}
                    </div>
                    <div class="admin-details">
                        <h4>{{ $admin->name() }}</h4>
                        <p>@trans('emails.disputeClosed.supportAgent')</p>
                    </div>
                </div>
            </div>
            
            <div class="reason-section">
                <h3>@trans('emails.disputeClosed.reasonForClosing')</h3>
                <div class="reason-text">
                    "{{ $reason }}"
                </div>
            </div>
            
            <div class="status-section">
                <h3>@trans('emails.disputeClosed.currentStatus')</h3>
                <div class="status-info">
                    <span class="status-icon">✅</span>
                    <span class="status-text">@trans('emails.disputeClosed.disputeClosedStatus')</span>
                </div>
                <p style="margin: 10px 0 0 0; color: #6c757d;">
                    @trans('emails.disputeClosed.statusMessage')
                </p>
            </div>
            
            <div class="next-steps">
                <h3>@trans('emails.disputeClosed.whatHappensNext')</h3>
                <ul>
                    <li><strong>@trans('emails.disputeClosed.step1')</strong></li>
                    <li><strong>@trans('emails.disputeClosed.step2')</strong></li>
                    <li><strong>@trans('emails.disputeClosed.step3')</strong></li>
                    <li><strong>@trans('emails.disputeClosed.step4')</strong></li>
                    <li><strong>@trans('emails.disputeClosed.step5')</strong></li>
                </ul>
            </div>
            
            <div class="button-container">
                <a href="{{ $disputeUrl }}" class="button">
                    @trans('emails.disputeClosed.viewTransactionDetails')
                </a>
            </div>
            
            <p><strong>@trans('emails.disputeClosed.thankYou')</strong> @trans('emails.disputeClosed.thankYouMessage')</p>
        </div>
        
        <div class="footer">
            <p>
                @trans('emails.disputeClosed.footerMessage', ['disputeId' => $dispute->id, 'transactionId' => $transaction->reference_code])<br>
                <a href="{{ config('app.url') }}">@trans('emails.disputeClosed.visitSafePocket')</a> |
                <a href="{{ config('app.url') }}/support">@trans('emails.disputeClosed.contactSupport')</a>
            </p>
            <p>
                <small>@trans('emails.disputeClosed.copyright', ['year' => date('Y')])</small>
            </p>
        </div>
    </div>
</body>
</html>

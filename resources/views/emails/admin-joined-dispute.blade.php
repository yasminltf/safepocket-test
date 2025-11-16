<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@trans('emails.adminJoinedDispute.subject', ['disputeId' => $dispute->id])</title>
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
            background-color: #6f5fa8;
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
            border-left: 4px solid #007bff;
            padding: 20px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .dispute-info h3 {
            margin: 0 0 10px 0;
            color: #007bff;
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
            border: 1px solid #d4edda;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            text-align: center;
        }
        .admin-section .admin-icon {
            font-size: 48px;
            color: #28a745;
            margin-bottom: 10px;
        }
        .admin-section h3 {
            color: #155724;
            margin: 10px 0;
        }
        .admin-section p {
            color: #155724;
            margin: 10px 0;
        }
        .button {
            display: inline-block;
            padding: 12px 30px;
            background-color: #6f5fa8;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            margin: 20px 0;
            transition: transform 0.2s ease;
        }
        .button:hover {
            transform: translateY(-1px);
        }
        .button-container {
            text-align: center;
            margin: 30px 0;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            color: #6c757d;
            font-size: 14px;
        }
        .footer a {
            color: #007bff;
            text-decoration: none;
        }
        .next-steps {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .next-steps h3 {
            color: #856404;
            margin: 0 0 15px 0;
        }
        .next-steps ul {
            margin: 0;
            padding-left: 20px;
            color: #856404;
        }
        .next-steps li {
            margin: 8px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header" style="background-color: #6f5fa8; color: white; padding: 30px 20px; text-align: center;">
            <h1 style="margin: 0; font-size: 24px; font-weight: 600; color: white;">🛡️ @trans('emails.adminJoinedDispute.title')</h1>
        </div>
        
        <div class="content">
            <div class="greeting">
                @trans('emails.adminJoinedDispute.greeting', ['name' => $user->name()])
            </div>
            
            <p>@trans('emails.adminJoinedDispute.message')</p>
            
            <div class="admin-section">
                <div class="admin-icon">👨‍💼</div>
                <h3>@trans('emails.adminJoinedDispute.agentJoined')</h3>
                <p>@trans('emails.adminJoinedDispute.agentDescription')</p>
            </div>
            
            <div class="dispute-info">
                <h3>📋 @trans('emails.adminJoinedDispute.disputeDetails')</h3>
                <div class="info-row">
                    <span class="info-label">@trans('emails.adminJoinedDispute.disputeId'):</span>
                    <span class="info-value">#{{ $dispute->id }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">@trans('emails.adminJoinedDispute.transactionId'):</span>
                    <span class="info-value">#{{ $transaction->id }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">@trans('emails.adminJoinedDispute.product'):</span>
                    <span class="info-value">{{ $transaction->product?->title ?? 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">@trans('emails.adminJoinedDispute.disputeReason'):</span>
                    <span class="info-value">{{ $dispute->reason }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">@trans('emails.adminJoinedDispute.assignedAgent'):</span>
                    <span class="info-value">{{ $admin->name() }}</span>
                </div>
            </div>
            
            <div class="next-steps">
                <h3>🎯 @trans('emails.adminJoinedDispute.whatHappensNext')</h3>
                <ul>
                    <li>@trans('emails.adminJoinedDispute.step1')</li>
                    <li>@trans('emails.adminJoinedDispute.step2')</li>
                    <li>@trans('emails.adminJoinedDispute.step3')</li>
                    <li>@trans('emails.adminJoinedDispute.step4')</li>
                    <li>@trans('emails.adminJoinedDispute.step5')</li>
                </ul>
            </div>
            
            <div class="button-container">
                <a href="{{ $disputeUrl }}" class="button" style="display: inline-block; padding: 12px 30px; background-color: #6f5fa8; color: white; text-decoration: none; border-radius: 6px; font-weight: 600; margin: 20px 0;">
                    💬 @trans('emails.adminJoinedDispute.continueChat')
                </a>
            </div>
            
            <p><strong>@trans('emails.adminJoinedDispute.important'):</strong> @trans('emails.adminJoinedDispute.importantMessage')</p>
            
            <p>@trans('emails.adminJoinedDispute.contactSupport')</p>
        </div>
        
        <div class="footer">
            <p>
                @trans('emails.adminJoinedDispute.emailFooter', ['disputeId' => $dispute->id])<br>
                <a href="{{ config('app.url') }}">@trans('emails.adminJoinedDispute.visitSafePocket')</a> |
                <a href="{{ config('app.url') }}/support">@trans('emails.adminJoinedDispute.contactSupportLink')</a>
            </p>
            <p>
                <small>@trans('emails.adminJoinedDispute.copyright', ['year' => date('Y')])</small>
            </p>
        </div>
    </div>
</body>
</html>

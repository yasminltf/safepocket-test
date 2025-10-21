<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@trans('emails.verificationRejected.subject')</title>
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
            border-bottom: 2px solid #dc3545;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #dc3545;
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
        .warning-icon {
            text-align: center;
            font-size: 4em;
            color: #dc3545;
            margin: 20px 0;
        }
        .verification-details {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #dc3545;
        }
        .verification-details h3 {
            margin-top: 0;
            color: #dc3545;
        }
        .rejection-reason {
            background-color: #fff3cd;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #ffc107;
        }
        .rejection-reason h3 {
            margin-top: 0;
            color: #856404;
        }
        .rejection-reason-text {
            background-color: #ffffff;
            padding: 15px;
            border-radius: 5px;
            font-style: italic;
            color: #333;
        }
        .next-steps {
            background-color: #d1ecf1;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #17a2b8;
        }
        .next-steps h3 {
            margin-top: 0;
            color: #17a2b8;
        }
        .next-steps ul {
            list-style: none;
            padding-left: 0;
        }
        .next-steps ul li {
            padding: 8px 0;
            padding-left: 25px;
            position: relative;
        }
        .next-steps ul li:before {
            content: "→";
            color: #17a2b8;
            font-weight: bold;
            position: absolute;
            left: 0;
        }
        .action-button {
            display: inline-block;
            padding: 15px 30px;
            background-color: #17a2b8;
            color: #ffffff !important;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            text-align: center;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            font-size: 0.9em;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 20px;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>@trans('emails.common.safePocket')</h1>
            <h2>@trans('emails.verificationRejected.title')</h2>
        </div>
        
        <div class="content">
            <div class="warning-icon">⚠</div>
            
            <p>@trans('emails.verificationRejected.greeting', ['name' => $user->name()])</p>
            
            <p>@trans('emails.verificationRejected.message')</p>
            
            <div class="verification-details">
                <h3>@trans('emails.verificationRejected.verificationDetails')</h3>
                <p><strong>@trans('emails.verificationRejected.idType'):</strong> {{ ucfirst(str_replace('_', ' ', $verification->id_type ?? 'N/A')) }}</p>
                <p><strong>@trans('emails.verificationRejected.submittedAt'):</strong> {{ $verification->created_at->format('Y-m-d H:i:s') }}</p>
                <p><strong>@trans('emails.verificationRejected.processedAt'):</strong> {{ now()->format('Y-m-d H:i:s') }}</p>
                <p><strong>@trans('emails.verificationRejected.status'):</strong> @trans('emails.verificationRejected.rejected')</p>
            </div>
            
            @if($rejectionReason)
            <div class="rejection-reason">
                <h3>@trans('emails.verificationRejected.rejectionReason')</h3>
                <div class="rejection-reason-text">
                    {{ $rejectionReason }}
                </div>
            </div>
            @endif
            
            <div class="next-steps">
                <h3>@trans('emails.verificationRejected.whatNext')</h3>
                <ul>
                    <li>@trans('emails.verificationRejected.step1')</li>
                    <li>@trans('emails.verificationRejected.step2')</li>
                    <li>@trans('emails.verificationRejected.step3')</li>
                    <li>@trans('emails.verificationRejected.step4')</li>
                </ul>
            </div>
            
            <p>@trans('emails.verificationRejected.supportMessage')</p>
            
            <center>
                <a href="{{ config('app.url') . '/profile/verification' }}" class="action-button">@trans('emails.verificationRejected.tryAgain')</a>
            </center>
            
            <p>@trans('emails.verificationRejected.contactSupport')</p>
            
            <p>Best regards,<br>
            @trans('emails.common.safePocket') Team</p>
        </div>
        
        <div class="footer">
            <p>@trans('emails.common.automatedMessage')</p>
            <p>@trans('emails.common.copyright', ['year' => date('Y')])</p>
        </div>
    </div>
</body>
</html>


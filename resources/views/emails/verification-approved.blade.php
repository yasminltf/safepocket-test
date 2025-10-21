<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@trans('emails.verificationApproved.subject')</title>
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
            border-bottom: 2px solid #28a745;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #28a745;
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
        .success-icon {
            text-align: center;
            font-size: 4em;
            color: #28a745;
            margin: 20px 0;
        }
        .verification-details {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #28a745;
        }
        .verification-details h3 {
            margin-top: 0;
            color: #28a745;
        }
        .level-badge {
            font-size: 1.3em;
            font-weight: bold;
            color: #28a745;
            text-align: center;
            padding: 15px;
            background-color: #e8f5e8;
            border-radius: 8px;
            margin: 15px 0;
        }
        .benefits-section {
            background-color: #e3f2fd;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #2196f3;
        }
        .benefits-section h3 {
            margin-top: 0;
            color: #2196f3;
        }
        .benefits-section ul {
            list-style: none;
            padding-left: 0;
        }
        .benefits-section ul li {
            padding: 8px 0;
            padding-left: 25px;
            position: relative;
        }
        .benefits-section ul li:before {
            content: "✓";
            color: #2196f3;
            font-weight: bold;
            position: absolute;
            left: 0;
        }
        .action-button {
            display: inline-block;
            padding: 15px 30px;
            background-color: #28a745;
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
            <h2>@trans('emails.verificationApproved.title')</h2>
        </div>
        
        <div class="content">
            <div class="success-icon">✓</div>
            
            <p>@trans('emails.verificationApproved.greeting', ['name' => $user->name()])</p>
            
            <p>@trans('emails.verificationApproved.message')</p>
            
            <div class="verification-details">
                <h3>@trans('emails.verificationApproved.verificationDetails')</h3>
                <p><strong>@trans('emails.verificationApproved.idType'):</strong> {{ ucfirst(str_replace('_', ' ', $verification->id_type ?? 'N/A')) }}</p>
                <p><strong>@trans('emails.verificationApproved.verifiedAt'):</strong> {{ now()->format('Y-m-d H:i:s') }}</p>
                <p><strong>@trans('emails.verificationApproved.status'):</strong> @trans('emails.verificationApproved.approved')</p>
                
                <div class="level-badge">
                    @trans('emails.verificationApproved.newLevel'): {{ ucfirst(str_replace('_', ' ', $newLevel)) }}
                </div>
            </div>
            
            <div class="benefits-section">
                <h3>@trans('emails.verificationApproved.benefits')</h3>
                <ul>
                    <li>@trans('emails.verificationApproved.benefit1')</li>
                    <li>@trans('emails.verificationApproved.benefit2')</li>
                    <li>@trans('emails.verificationApproved.benefit3')</li>
                    <li>@trans('emails.verificationApproved.benefit4')</li>
                </ul>
            </div>
            
            <p>@trans('emails.verificationApproved.nextSteps')</p>
            
            <center>
                <a href="{{ config('app.url') }}" class="action-button">@trans('emails.verificationApproved.viewProfile')</a>
            </center>
            
            <p>@trans('emails.verificationApproved.thankYou')</p>
            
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


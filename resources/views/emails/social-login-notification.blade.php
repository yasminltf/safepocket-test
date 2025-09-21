<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@trans('emails.socialLoginNotification.subject', ['provider' => $providerName])</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f8f9fa;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            color: #ffffff;
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        .content {
            padding: 40px 30px;
        }
        .icon {
            width: 60px;
            height: 60px;
            @if($provider === 'google')
                background: linear-gradient(135deg, #4285f4 0%, #34a853 100%);
            @elseif($provider === 'facebook')
                background: linear-gradient(135deg, #1877f2 0%, #42a5f5 100%);
            @else
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            @endif
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 24px;
            color: #ffffff;
        }
        .message {
            text-align: center;
            margin-bottom: 30px;
        }
        .message h2 {
            color: #333;
            font-size: 20px;
            margin-bottom: 15px;
        }
        .message p {
            color: #666;
            margin-bottom: 15px;
        }
        .login-details {
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .login-details h3 {
            color: #495057;
            margin: 0 0 10px 0;
            font-size: 16px;
        }
        .login-details p {
            color: #6c757d;
            margin: 5px 0;
            font-size: 14px;
        }
        .security-notice {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .security-notice h3 {
            color: #856404;
            margin: 0 0 10px 0;
            font-size: 16px;
        }
        .security-notice p {
            color: #856404;
            margin: 0;
            font-size: 14px;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 20px 30px;
            text-align: center;
            border-top: 1px solid #e9ecef;
        }
        .footer p {
            color: #6c757d;
            font-size: 14px;
            margin: 0;
        }
        .welcome-section {
            background-color: #e8f5e8;
            border: 1px solid #c3e6c3;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            text-align: center;
        }
        .welcome-section h3 {
            color: #155724;
            margin: 0 0 10px 0;
            font-size: 18px;
        }
        .welcome-section p {
            color: #155724;
            margin: 5px 0;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>@trans('emails.common.safePocket')</h1>
        </div>
        
        <div class="content">
            <div class="icon">
                🔐
            </div>
            
            <div class="message">
                @if($isFirstLogin)
                    <h2>@trans('emails.socialLoginNotification.welcomeTitle')</h2>
                    <p>@trans('emails.socialLoginNotification.greeting', ['name' => $user->name])</p>
                    <p>@trans('emails.socialLoginNotification.firstLoginMessage', ['provider' => $providerName])</p>
                @else
                    <h2>@trans('emails.socialLoginNotification.loginDetectedTitle', ['provider' => $providerName])</h2>
                    <p>@trans('emails.socialLoginNotification.greeting', ['name' => $user->name])</p>
                    <p>@trans('emails.socialLoginNotification.loginMessage', ['provider' => $providerName])</p>
                @endif
            </div>

            @if($isFirstLogin)
                <div class="welcome-section">
                    <h3>🎉 @trans('emails.socialLoginNotification.accountCreatedTitle')</h3>
                    <p>@trans('emails.socialLoginNotification.accountCreatedMessage', ['provider' => $providerName])</p>
                </div>
            @endif
            
            <div class="login-details">
                <h3>📋 @trans('emails.socialLoginNotification.loginDetails')</h3>
                <p><strong>@trans('emails.socialLoginNotification.account'):</strong> {{ $user->email }}</p>
                <p><strong>@trans('emails.socialLoginNotification.loginMethod'):</strong> {{ $providerName }} OAuth</p>
                <p><strong>@trans('emails.socialLoginNotification.loginTime'):</strong> {{ $loginTime }}</p>
                @if($isFirstLogin)
                    <p><strong>@trans('emails.socialLoginNotification.accountStatus'):</strong> @trans('emails.socialLoginNotification.newlyCreated')</p>
                @endif
            </div>
            
            <div class="security-notice">
                <h3>🛡️ @trans('emails.socialLoginNotification.securityNotice')</h3>
                <p>@trans('emails.socialLoginNotification.securityMessage')</p>
            </div>
        </div>
        
        <div class="footer">
            <p>@trans('emails.socialLoginNotification.automatedMessage')</p>
            <p>@trans('emails.common.copyright', ['year' => date('Y')])</p>
        </div>
    </div>
</body>
</html> 
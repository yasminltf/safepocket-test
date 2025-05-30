<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password {{ ucfirst($action) }}</title>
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
        .button {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #ffffff;
            text-decoration: none;
            padding: 12px 24px;
            border-radius: 6px;
            font-weight: 600;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>SafePocket</h1>
        </div>
        
        <div class="content">
            <div class="icon">
                🔐
            </div>
            
            <div class="message">
                <h2>Password {{ ucfirst($action) }} Successfully</h2>
                <p>Hello {{ $user->name() }},</p>
                <p>Your password has been <strong>{{ $action }}</strong> successfully for your SafePocket account.</p>
                
                @if($isCreating)
                    <p>You can now use this password to sign in to your account directly, in addition to your social login options.</p>
                @else
                    <p>This change was completed on {{ now()->format('F j, Y \a\t g:i A') }}.</p>
                @endif
            </div>
            
            <div class="security-notice">
                <h3>🛡️ Security Notice</h3>
                <p>If you did not make this change, please contact our support team immediately to secure your account.</p>
            </div>
        </div>
        
        <div class="footer">
            <p>This is an automated message from SafePocket. Please do not reply to this email.</p>
            <p>&copy; {{ date('Y') }} SafePocket. All rights reserved.</p>
        </div>
    </div>
</body>
</html> 
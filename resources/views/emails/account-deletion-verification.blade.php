<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Deletion Verification - SafePocket</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f8f9fa;
        }
        .container {
            background-color: #ffffff;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #22D15E;
            margin-bottom: 10px;
        }
        .title {
            font-size: 28px;
            font-weight: bold;
            color: #1a1a1a;
            margin-bottom: 10px;
        }
        .subtitle {
            font-size: 16px;
            color: #666;
            margin-bottom: 30px;
        }
        .verification-code {
            background-color: #f8f9fa;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            margin: 30px 0;
        }
        .code {
            font-size: 32px;
            font-weight: bold;
            color: #22D15E;
            letter-spacing: 4px;
            font-family: 'Courier New', monospace;
        }
        .warning {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 20px;
            margin: 30px 0;
        }
        .warning-title {
            font-weight: bold;
            color: #856404;
            margin-bottom: 10px;
        }
        .warning-text {
            color: #856404;
            font-size: 14px;
        }
        .info {
            background-color: #e7f3ff;
            border: 1px solid #b3d9ff;
            border-radius: 8px;
            padding: 20px;
            margin: 30px 0;
        }
        .info-title {
            font-weight: bold;
            color: #0066cc;
            margin-bottom: 10px;
        }
        .info-text {
            color: #0066cc;
            font-size: 14px;
        }
        .footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e9ecef;
            color: #666;
            font-size: 14px;
        }
        .button {
            display: inline-block;
            background-color: #22D15E;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            margin: 20px 0;
        }
        .expires {
            font-size: 12px;
            color: #999;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="{{ asset('logo.png') }}" alt="SafePocket Logo" style="width: 56px; height: 65px; margin-bottom: 15px;">
            <h1 class="title">Account Deletion Verification</h1>
            <p class="subtitle">Please enter the verification code below to confirm your account deletion request</p>
        </div>

        <div class="verification-code">
            <p style="margin-bottom: 15px; color: #666;">Your verification code is:</p>
            <div class="code">{{ $code }}</div>
            <p class="expires">This code expires in 10 minutes</p>
        </div>

        <div class="warning">
            <div class="warning-title">⚠️ Important Warning</div>
            <div class="warning-text">
                This action will permanently delete your account and all associated data. 
                This process cannot be undone once completed. Your account will be scheduled 
                for deletion in 14 days, during which time you can cancel the request by logging in.
            </div>
        </div>

        <div class="info">
            <div class="info-title">ℹ️ What happens next?</div>
            <div class="info-text">
                <ul style="margin: 0; padding-left: 20px;">
                    <li>Your account will be scheduled for deletion in 14 days</li>
                    <li>You can cancel this request at any time by logging into your account</li>
                    <li>You will receive a confirmation email once the deletion is complete</li>
                    <li>All your data will be permanently removed from our systems</li>
                </ul>
            </div>
        </div>

        <div style="text-align: center; margin: 30px 0;">
            <p style="color: #666; margin-bottom: 20px;">
                If you did not request this account deletion, please ignore this email and 
                consider changing your password for security.
            </p>
        </div>

        <div class="footer">
            <p>This email was sent to {{ $user->email }}</p>
            <p>If you have any questions, please contact our support team</p>
            <p>&copy; {{ date('Y') }} SafePocket. All rights reserved.</p>
        </div>
    </div>
</body>
</html> 
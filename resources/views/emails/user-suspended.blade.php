<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Suspended - SafePocket</title>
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
            text-align: center;
            margin-bottom: 30px;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .logo .safe {
            color: #10b981;
        }
        .content {
            background-color: #f9f9f9;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .warning {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .reason-box {
            background-color: #f3f4f6;
            border-left: 4px solid #dc2626;
            padding: 15px;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            font-size: 12px;
            color: #666;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">
            <img src="https://safepocket.eu/images/logo.svg" alt="SafePocket Logo" style="width: 56px; height: 65px;">
            <span class="safe">Safe</span>Pocket
        </div>
    </div>

    <div class="content">
        <h2>Account Suspended</h2>
        
        <p>Hi {{ $user->name }},</p>
        
        <div class="warning">
            <strong>Important Notice:</strong> Your SafePocket account has been suspended and you will not be able to access the platform until further notice.
        </div>
        
        <p>We regret to inform you that your SafePocket account has been suspended due to a violation of our terms of service or community guidelines.</p>
        
        @if($reason)
        <div class="reason-box">
            <strong>Reason for suspension:</strong><br>
            {{ $reason }}
        </div>
        @endif
        
        <p><strong>What this means:</strong></p>
        <ul>
            <li>You will not be able to log in to your account</li>
            <li>You cannot create or participate in transactions</li>
            <li>Your account balance remains secure</li>
            <li>You will not receive platform notifications</li>
        </ul>
        
        <p>If you believe this suspension was made in error, or if you would like to appeal this decision, please contact our support team immediately.</p>
        
        <p>We take account security and platform integrity seriously, and we appreciate your understanding.</p>
        
        <p>Best regards,<br>
        The SafePocket Team</p>
    </div>

    <div class="footer">
        <p>This email was sent to {{ $user->email }}</p>
        <p>&copy; {{ date('Y') }} SafePocket. All rights reserved.</p>
    </div>
</body>
</html>

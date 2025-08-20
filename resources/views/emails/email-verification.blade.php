<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Your Email - SafePocket</title>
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
        .button {
            display: inline-block;
            background-color: #10b981;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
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
        <h2>Welcome to SafePocket!</h2>
        
        <p>Hi {{ $user->name }},</p>
        
        <p>Thank you for registering with SafePocket! To complete your registration and start using our secure wallet service, please verify your email address by clicking the button below:</p>
        
        <div style="text-align: center;">
            <a href="{{ $verificationUrl }}" class="button">Verify Email Address</a>
        </div>
        
        <p>If the button doesn't work, you can copy and paste this link into your browser:</p>
        <p style="word-break: break-all; color: #666;">{{ $verificationUrl }}</p>
        
        <p>This verification link will expire in 60 minutes for security reasons.</p>
        
        <p>If you didn't create an account with SafePocket, you can safely ignore this email.</p>
    </div>

    <div class="footer">
        <p>This email was sent to {{ $user->email }}</p>
        <p>&copy; {{ date('Y') }} SafePocket. All rights reserved.</p>
    </div>
</body>
</html> 
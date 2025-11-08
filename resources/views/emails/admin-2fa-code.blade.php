<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin 2FA Code - {{ $actionDescription }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
            background-color: #f9f9f9;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            padding: 20px 0;
            border-bottom: 1px solid #eee;
        }
        .logo {
            max-width: 150px;
            height: auto;
        }
        .content {
            padding: 30px 0;
        }
        .code-container {
            background-color: #f8f9fa;
            border: 2px dashed #007bff;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            margin: 20px 0;
        }
        .code {
            font-size: 32px;
            font-weight: bold;
            color: #007bff;
            letter-spacing: 4px;
            font-family: 'Courier New', monospace;
        }
        .warning {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 5px;
            padding: 15px;
            margin: 20px 0;
            color: #856404;
        }
        .footer {
            border-top: 1px solid #eee;
            padding: 20px 0;
            text-align: center;
            color: #666;
            font-size: 14px;
        }
        .action-details {
            background-color: #e9ecef;
            border-radius: 5px;
            padding: 15px;
            margin: 20px 0;
        }
        .action-details strong {
            color: #495057;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="{{ $message->embed(public_path('logo.png')) }}" alt="SafePocket" class="logo">
            <h1 style="color: #007bff; margin: 10px 0;">Admin 2FA Verification</h1>
        </div>

        <div class="content">
            <h2>Two-Factor Authentication Required</h2>
            
            <p>Hello Admin,</p>
            
            <p>A sensitive action requires your verification. Please use the code below to proceed with the following action:</p>

            <div class="action-details">
                <strong>Action:</strong> {{ $actionDescription }}<br>
                <strong>Target:</strong> {{ ucfirst(str_replace('_', ' ', $twoFactorCode->target_type)) }} ID #{{ $twoFactorCode->target_id }}<br>
                <strong>Requested at:</strong> {{ $twoFactorCode->created_at->format('Y-m-d H:i:s T') }}
            </div>

            <div class="code-container">
                <div style="margin-bottom: 10px; font-size: 14px; color: #666;">Your verification code is:</div>
                <div class="code">{{ $twoFactorCode->code }}</div>
            </div>

            <div class="warning">
                <strong>Important:</strong>
                <ul style="margin: 10px 0; padding-left: 20px;">
                    <li>This code expires in {{ config('app.admin_2fa.code_expiry_minutes', 10) }} minutes ({{ $twoFactorCode->expires_at->format('H:i:s T') }})</li>
                    <li>This code can only be used once</li>
                    <li>If you didn't request this action, please ignore this email</li>
                    <li>Do not share this code with anyone</li>
                </ul>
            </div>

            <p>If you need to request a new code, you can do so from the admin panel by trying the action again.</p>

            <p>Best regards,<br>
            SafePocket Security Team</p>
        </div>

        <div class="footer">
            <p>This is an automated security notification from SafePocket.<br>
            If you have any questions, please contact the system administrator.</p>
            <p style="margin-top: 10px;">
                <small>Generated at: {{ now()->format('Y-m-d H:i:s T') }}</small>
            </p>
        </div>
    </div>
</body>
</html>

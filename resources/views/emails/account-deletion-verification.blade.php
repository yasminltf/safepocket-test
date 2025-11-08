<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@trans('emails.accountDeletionVerification.title')</title>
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
            <img src="{{ $message->embed(public_path('logo.png')) }}" alt="SafePocket Logo" style="width: 56px; height: 65px; margin-bottom: 15px;">
            <h1 class="title">@trans('emails.accountDeletionVerification.title')</h1>
            <p class="subtitle">@trans('emails.accountDeletionVerification.subtitle')</p>
        </div>

        <div class="verification-code">
            <p style="margin-bottom: 15px; color: #666;">@trans('emails.accountDeletionVerification.verificationCode')</p>
            <div class="code">{{ $code }}</div>
            <p class="expires">@trans('emails.accountDeletionVerification.expires')</p>
        </div>

        <div class="warning">
            <div class="warning-title">⚠️ @trans('emails.accountDeletionVerification.warningTitle')</div>
            <div class="warning-text">
                @trans('emails.accountDeletionVerification.warningDescription')
            </div>
        </div>

        <div class="info">
            <div class="info-title">ℹ️ @trans('emails.accountDeletionVerification.infoTitle')</div>
            <div class="info-text">
                <ul style="margin: 0; padding-left: 20px;">
                    <li>@trans('emails.accountDeletionVerification.infoPoint1')</li>
                    <li>@trans('emails.accountDeletionVerification.infoPoint2')</li>
                    <li>@trans('emails.accountDeletionVerification.infoPoint3')</li>
                    <li>@trans('emails.accountDeletionVerification.infoPoint4')</li>
                </ul>
            </div>
        </div>

        <div style="text-align: center; margin: 30px 0;">
            <p style="color: #666; margin-bottom: 20px;">
                @trans('emails.accountDeletionVerification.footerTitle')
                @trans('emails.accountDeletionVerification.footerDescription')
            </p>
        </div>

        <div class="footer">
            <p>@trans('emails.accountDeletionVerification.footerEmail', ['email' => $user->email])</p>
            <p>@trans('emails.accountDeletionVerification.footerSupport', ['email' => 'support@safepocket.eu'])</p>
            <p>&copy; {{ date('Y') }} @trans('emails.accountDeletionVerification.footerCopyright')</p>
        </div>
    </div>
</body>
</html> 
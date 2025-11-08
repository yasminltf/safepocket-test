<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@trans('emails.userUnsuspended.subject')</title>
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
        .success {
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .wallet-box {
            background-color: #f0f9ff;
            border-left: 4px solid #0ea5e9;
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
            <img src="{{ $message->embed(public_path('logo.png')) }}" alt="@trans('emails.common.logoAlt')" style="width: 56px; height: 65px;">
            <span class="safe">Safe</span>@trans('emails.common.safePocket')
        </div>
    </div>

    <div class="content">
        <h2>@trans('emails.userUnsuspended.title')</h2>
        
        <p>@trans('emails.userUnsuspended.greeting', ['name' => $user->name])</p>
        
        <div class="success">
            <strong>@trans('emails.userUnsuspended.goodNews'):</strong> @trans('emails.userUnsuspended.accountRestored')
        </div>
        
        <p>@trans('emails.userUnsuspended.message')</p>
        
        <div class="wallet-box">
            <strong>@trans('emails.userUnsuspended.walletBalance'):</strong><br>
            <span style="font-size: 18px; font-weight: bold; color: #0ea5e9;">€{{ number_format($walletBalance, 2) }}</span>
        </div>
        
        <p><strong>@trans('emails.userUnsuspended.whatYouCanDo'):</strong></p>
        <ul>
            <li>@trans('emails.userUnsuspended.canLogin')</li>
            <li>@trans('emails.userUnsuspended.canTransact')</li>
            <li>@trans('emails.userUnsuspended.canWithdraw')</li>
            <li>@trans('emails.userUnsuspended.fullAccess')</li>
        </ul>
        
        <p>@trans('emails.userUnsuspended.thankYou')</p>
        
        <p>Best regards,<br>
        @trans('emails.common.safePocket') Team</p>
    </div>

    <div class="footer">
        <p>@trans('emails.common.sentTo', ['email' => $user->email])</p>
        <p>@trans('emails.common.copyright', ['year' => date('Y')])</p>
    </div>
</body>
</html>

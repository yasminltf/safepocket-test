<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@trans('emails.userSuspended.subject')</title>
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
            <img src="{{ $message->embed(public_path('logo.png')) }}" alt="@trans('emails.common.logoAlt')" style="width: 56px; height: 65px;">
            <span class="safe">Safe</span>@trans('emails.common.safePocket')
        </div>
    </div>

    <div class="content">
        <h2>@trans('emails.userSuspended.title')</h2>
        
        <p>@trans('emails.userSuspended.greeting', ['name' => $user->name])</p>
        
        <div class="warning">
            <strong>@trans('emails.userSuspended.importantNotice'):</strong> @trans('emails.userSuspended.suspensionNotice')
        </div>
        
        <p>@trans('emails.userSuspended.message')</p>
        
        @if($reason)
        <div class="reason-box">
            <strong>@trans('emails.userSuspended.reasonForSuspension'):</strong><br>
            {{ $reason }}
        </div>
        @endif
        
        <p><strong>@trans('emails.userSuspended.whatThisMeans'):</strong></p>
        <ul>
            <li>@trans('emails.userSuspended.cannotLogin')</li>
            <li>@trans('emails.userSuspended.cannotTransact')</li>
            <li>@trans('emails.userSuspended.balanceSecure')</li>
            <li>@trans('emails.userSuspended.noNotifications')</li>
        </ul>
        
        <div class="reason-box" style="background-color: #f0f9ff; border-left-color: #0ea5e9;">
            <strong>@trans('emails.userSuspended.walletBalance'):</strong><br>
            <span style="font-size: 18px; font-weight: bold; color: #0ea5e9;">€{{ number_format($walletBalance, 2) }}</span>
        </div>
        
        <p>@trans('emails.userSuspended.appealInstructions')</p>
        
        <p>@trans('emails.userSuspended.appreciation')</p>
        
        <p>Best regards,<br>
        @trans('emails.common.safePocket') Team</p>
    </div>

    <div class="footer">
        <p>@trans('emails.common.sentTo', ['email' => $user->email])</p>
        <p>@trans('emails.common.copyright', ['year' => date('Y')])</p>
    </div>
</body>
</html>

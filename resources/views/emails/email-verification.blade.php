<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@trans('emails.emailVerification.subject')</title>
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
            <img src="{{ $message->embed(public_path('logo.png')) }}" alt="@trans('emails.common.logoAlt')" style="width: 56px; height: 65px;">

            <span class="safe">Safe</span>@trans('emails.common.safePocket')
        </div>
    </div>

    <div class="content">
        <h2>@trans('emails.emailVerification.title')</h2>
        
        <p>@trans('emails.emailVerification.greeting', ['name' => $user->name])</p>
        
        <p>@trans('emails.emailVerification.message')</p>
        
        <div style="text-align: center;">
            <a href="{{ $verificationUrl }}" class="button">@trans('emails.emailVerification.verifyButton')</a>
        </div>
        
        <p>@trans('emails.emailVerification.linkFallback')</p>
        <p style="word-break: break-all; color: #666;">{{ $verificationUrl }}</p>
        
        <p>@trans('emails.emailVerification.expiration')</p>
        
        <p>@trans('emails.emailVerification.ignoreMessage')</p>
    </div>

    <div class="footer">
        <p>@trans('emails.common.sentTo', ['email' => $user->email])</p>
        <p>@trans('emails.common.copyright', ['year' => date('Y')])</p>
    </div>
</body>
</html> 
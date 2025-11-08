<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@trans('emails.signupVerification.subject')</title>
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
            margin-bottom: 15px;
        }
        .content {
            padding: 30px 20px;
        }
        .button {
            display: inline-block;
            padding: 12px 24px;
            background-color: #10b981;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-weight: 600;
            margin: 20px 0;
            text-align: center;
        }
        .footer {
            text-align: center;
            padding: 20px;
            font-size: 12px;
            color: #666;
            border-top: 1px solid #eee;
        }
        @media only screen and (max-width: 600px) {
            .container {
                width: 100%;
                border-radius: 0;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="{{ $message->embed(public_path('logo.png')) }}" alt="@trans('emails.common.logoAlt')" class="logo">
            <h1>@trans('emails.signupVerification.title')</h1>
        </div>
        
        <div class="content">
            <p>@trans('emails.signupVerification.greeting')</p>
            
            <p>@trans('emails.signupVerification.message')</p>
            
            <p style="text-align: center;">
                <a href="{{ $verificationUrl }}" class="button">@trans('emails.signupVerification.verifyButton')</a>
            </p>
            
            <p>@trans('emails.signupVerification.expiration')</p>
            
            <p>@trans('emails.signupVerification.ignoreMessage')</p>
            
            <p>Best regards,<br>@trans('emails.common.safePocket') Team</p>
        </div>
        
        <div class="footer">
            <p>@trans('emails.common.copyright', ['year' => date('Y')])</p>
            <p>@trans('emails.signupVerification.linkFallback')</p>
            <p style="word-break: break-all;">{{ $verificationUrl }}</p>
        </div>
    </div>
</body>
</html> 
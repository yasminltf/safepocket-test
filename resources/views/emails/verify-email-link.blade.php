<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@transWithDefault('emails.emailVerification.subject', 'Verify your email', [], $locale)</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px; background-color: #f4f4f4; }
        .container { background-color: #ffffff; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #007bff; padding-bottom: 20px; }
        .header h1 { color: #007bff; margin: 0; font-size: 2em; }
        .content { margin-bottom: 30px; }
        .action-button { display: inline-block; padding: 12px 24px; background-color: #007bff; color: #ffffff !important; text-decoration: none; border-radius: 6px; font-weight: bold; text-align: center; margin: 20px 0; }
        .footer { text-align: center; font-size: 0.9em; color: #666; border-top: 1px solid #ddd; padding-top: 20px; margin-top: 30px; }
    </style>
    </head>
<body>
    <div class="container">
        <div class="header">
            <h1>@transWithDefault('emails.common.safePocket', 'SafePocket', [], $locale)</h1>
        </div>

        <div class="content">
            <p>@transWithDefault('emails.emailVerification.greeting', 'Hi :name,', ['name' => $user->name() ?? $user->name], $locale)</p>
            <p>@transWithDefault('emails.emailVerification.message', 'Thanks for signing up! Please confirm your email address to continue.', [], $locale)</p>

            <center>
                <a href="{{ $verificationUrl }}" class="action-button">@transWithDefault('emails.emailVerification.verifyButton', 'Verify Email', [], $locale)</a>
            </center>

            <p>@transWithDefault('emails.emailVerification.linkFallback', 'If the button does not work, copy and paste this link into your browser:', [], $locale)</p>
            <p><a href="{{ $verificationUrl }}">{{ $verificationUrl }}</a></p>

            <p>@transWithDefault('emails.emailVerification.expiration', 'This link will expire in 60 minutes.', [], $locale)</p>
        </div>

        <div class="footer">
            <p>@transWithDefault('emails.common.automatedMessage', 'This is an automated message, please do not reply.', [], $locale)</p>
            <p>@transWithDefault('emails.common.copyright', '© :year SafePocket. All rights reserved.', ['year' => date('Y')], $locale)</p>
        </div>
    </div>
</body>
</html>



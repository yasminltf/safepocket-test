<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SafePocket Invitation</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; color: #111827; }
        .btn { display:inline-block; background:#22D15E; color:#fff; padding:12px 18px; border-radius:10px; text-decoration:none; }
    </style>
    </head>
<body>
    <h2>You are invited to SafePocket</h2>
    <p>Hello {{ $inviteeEmail }},</p>
    <p>You have been invited to join SafePocket to participate in transaction #{{ $transaction->reference_code }}.</p>
    <p>Please click the button below to create your account and view the transaction details.</p>
    <p>
        <a href="{{ $inviteUrl }}" class="btn">Join SafePocket</a>
    </p>
    <p>If the button doesn't work, copy and paste this link in your browser:</p>
    <p><a href="{{ $inviteUrl }}">{{ $inviteUrl }}</a></p>
    <p>Thank you,<br>SafePocket Team</p>
</body>
</html>



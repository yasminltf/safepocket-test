<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@trans('emails.transactionInvite.subject')</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; color: #111827; }
        .btn { display:inline-block; background:#22D15E; color:#fff; padding:12px 18px; border-radius:10px; text-decoration:none; }
    </style>
    </head>
<body>
    <h2>@trans('emails.transactionInvite.title')</h2>
    <p>@trans('emails.transactionInvite.greeting', ['email' => $inviteeEmail])</p>
    <p>@trans('emails.transactionInvite.message', ['reference' => $transaction->reference_code])</p>
    <p>@trans('emails.transactionInvite.instructions')</p>
    <p>
        <a href="{{ $inviteUrl }}" class="btn">@trans('emails.transactionInvite.joinButton')</a>
    </p>
    <p>@trans('emails.transactionInvite.linkFallback')</p>
    <p><a href='{{ $inviteUrl }}'>{{ $inviteUrl }}</a></p>
    <p>@trans('emails.transactionInvite.thankYou'),<br>@trans('emails.common.safePocket') Team</p>
</body>
</html>



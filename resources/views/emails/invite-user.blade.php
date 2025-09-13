<x-mail::message>
# You're invited to join SafePocket

Hi,

{{ $invitation->inviter->name ?? 'A SafePocket user' }} has invited you to join SafePocket.

Click the button below to create your account or log in. Your referral will be applied automatically.

<x-mail::button :url="route('invitation.accept', ['token' => $invitation->token])">
Accept Invitation
</x-mail::button>

If the button doesn't work, copy and paste this link into your browser:

{{ route('invitation.accept', ['token' => $invitation->token]) }}

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>

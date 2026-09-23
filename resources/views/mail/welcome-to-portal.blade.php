@component('mail::message')
# Welcome to your portal

Hi {{ $client->name ?? 'there' }},

{{ $agency }} has opened a client portal for you. It is the fastest way to keep up with your projects.

<x-mail::panel>
- Track your invoices and pay them online
- Follow the status of your projects
- Message the team directly, in real time
</x-mail::panel>

Set a password to get started — the link below is personal to you.

<x-mail::button :url="$setupUrl" color="primary">
Set your password
</x-mail::button>

Already have a password? Sign in any time at [{{ $portalUrl }}]({{ $portalUrl }}).

Thanks,<br>
{{ $agency }}
@endcomponent

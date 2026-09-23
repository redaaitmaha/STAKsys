@component('mail::message')
# New message from {{ $senderName }}

You have an unread message in **{{ $conversation->displayName() }}**.

<x-mail::panel>
{{ $excerpt }}
</x-mail::panel>

<x-mail::button :url="$threadUrl" color="primary">
Open conversation
</x-mail::button>

You are receiving this because the message is still unread in your inbox.

Thanks,<br>
{{ config('app.name', 'STAK') }}
@endcomponent

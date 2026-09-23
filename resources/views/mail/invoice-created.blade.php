@component('mail::message')
# Invoice {{ $invoice->number }}

Hi {{ $client->name ?? 'there' }},

{{ $agency }} has issued a new invoice for you. You can view the full breakdown and pay it from your portal.

<x-mail::table>
| Detail | Value |
| :----- | ----: |
| Invoice | {{ $invoice->number }} |
| Issued | {{ optional($invoice->issue_date)->format('M j, Y') ?? '—' }} |
| Due | {{ optional($invoice->due_date)->format('M j, Y') ?? 'On receipt' }} |
| Amount due | {{ $currency }} {{ number_format($invoice->balance(), 2) }} |
</x-mail::table>

@if ($invoice->description)
**{{ $invoice->description }}**
@endif

<x-mail::button :url="$payUrl" color="primary">
View &amp; Pay
</x-mail::button>

If the button does not work, copy this link into your browser:

{{ $payUrl }}

Thanks,<br>
{{ $agency }}
@endcomponent

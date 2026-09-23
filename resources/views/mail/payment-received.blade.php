@component('mail::message')
# {{ $forClient ? 'Payment received' : 'Payment recorded' }}

@if ($forClient)
Thanks — we have received your payment for invoice **{{ $invoice->number }}**.
@else
{{ $client->name ?? 'Your client' }} has paid invoice **{{ $invoice->number }}**.
@endif

<x-mail::table>
| Detail | Value |
| :----- | ----: |
| Invoice | {{ $invoice->number }} |
| Amount paid | {{ $currency }} {{ number_format($payment->amount, 2) }} |
| Paid on | {{ optional($payment->paid_on)->format('M j, Y') ?? now()->format('M j, Y') }} |
| Method | {{ ucfirst($payment->method ?? 'manual') }} |
| Outstanding balance | {{ $currency }} {{ number_format($balance, 2) }} |
</x-mail::table>

@if ($balance <= 0)
<x-mail::panel>
Invoice {{ $invoice->number }} is now settled in full. Thank you!
</x-mail::panel>
@else
A balance of **{{ $currency }} {{ number_format($balance, 2) }}** remains on this invoice.

<x-mail::button :url="$invoiceUrl" color="primary">
View invoice
</x-mail::button>
@endif

Thanks,<br>
{{ config('app.name', 'STAK') }}
@endcomponent

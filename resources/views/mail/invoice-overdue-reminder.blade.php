@component('mail::message')
# Invoice {{ $invoice->number }} is overdue

Hi {{ $client->name ?? 'there' }},

@if ($daysOverdue > 0)
This invoice is now **{{ $daysOverdue }} {{ \Illuminate\Support\Str::plural('day', $daysOverdue) }} overdue**.
@else
This invoice is past its due date.
@endif

<x-mail::table>
| Detail | Value |
| :----- | ----: |
| Invoice | {{ $invoice->number }} |
| Due | {{ optional($invoice->due_date)->format('M j, Y') ?? '—' }} |
| Outstanding | {{ $currency }} {{ number_format($balance, 2) }} |
</x-mail::table>

If payment is already on its way, please disregard this note.

<x-mail::button :url="$payUrl" color="primary">
Pay this invoice
</x-mail::button>

If anything about this invoice is unclear, just reply to this email.

Thanks,<br>
{{ config('app.name', 'STAK') }}
@endcomponent

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $invoice->number }}</title>
    <style>
        @page { margin: 0; }
        * { box-sizing: border-box; }
        body {
            font-family: "DejaVu Sans", Helvetica, Arial, sans-serif;
            color: #181512;
            font-size: 12px;
            margin: 0;
            padding: 44px 48px;
        }

        /* ---------- Header / brand ---------- */
        .header { width: 100%; margin-bottom: 6px; }
        .brand { width: 60%; vertical-align: top; }
        .brand .brand-row { margin-bottom: 8px; }
        .brand img.logo {
            max-height: 40px;
            max-width: 160px;
            object-fit: contain;
            vertical-align: middle;
        }
        .brand .logo-fallback {
            display: inline-block;
            width: 40px;
            height: 40px;
            line-height: 40px;
            border-radius: 10px;
            background: #e8551f;
            color: #ffffff;
            font-size: 16px;
            font-weight: bold;
            text-align: center;
            vertical-align: middle;
        }
        .brand-name { font-size: 19px; font-weight: bold; margin: 0 0 2px; letter-spacing: 0; }
        .brand-meta { color: #6b7280; font-size: 11px; line-height: 1.5; }
        .invoice-title { width: 40%; text-align: right; vertical-align: top; }
        .invoice-title h1 {
            font-size: 30px;
            margin: 0 0 6px;
            color: #e8551f;
            letter-spacing: 3px;
            font-weight: bold;
        }
        .invoice-title .number { font-size: 14px; font-weight: bold; }

        /* ---------- Status pill ---------- */
        .status-pill {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 10px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 6px;
        }
        .status-paid { background: #dcfce7; color: #166534; }
        .status-partial { background: #dbeafe; color: #1e40af; }
        .status-overdue { background: #fee2e2; color: #991b1b; }
        .status-disputed { background: #ffedd5; color: #9a3412; }
        .status-sent, .status-draft { background: #f3f4f6; color: #374151; }
        .status-due_soon { background: #f3f4f6; color: #374151; }
        .status-written_off { background: #e5e7eb; color: #4b5563; }

        /* ---------- Meta section ---------- */
        .meta-section { width: 100%; margin: 22px 0 8px; }
        .meta-box { width: 48%; vertical-align: top; }
        .meta-box h3 {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #6b7280;
            margin: 0 0 6px;
            font-weight: bold;
        }
        .meta-box p { margin: 0; line-height: 1.6; letter-spacing: normal; }
        .meta-box .name { font-weight: bold; font-size: 14px; letter-spacing: normal; }
        .meta-box .company { font-size: 12px; color: #4b5563; }

        /* ---------- Line items ---------- */
        table.items { width: 100%; margin-top: 20px; border-collapse: collapse; }
        table.items th {
            background: #181512;
            color: #ffffff;
            text-align: left;
            padding: 9px 12px;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-weight: bold;
        }
        table.items td { padding: 10px 12px; border-bottom: 1px solid #e5e7eb; }
        table.items .desc { font-weight: bold; }
        table.items .num-cell { text-align: right; white-space: nowrap; }
        .currency { font-size: 9px; font-weight: normal; color: #6b7280; margin-right: 3px; text-transform: uppercase; }

        /* ---------- Totals ---------- */
        .totals { margin-top: 4px; margin-left: 55%; }
        .totals table { width: 100%; border-collapse: collapse; }
        .totals td { padding: 6px 10px; }
        .totals .label { color: #6b7280; }
        .totals .value { text-align: right; font-weight: bold; }
        .totals tr.grand td {
            background: #faf8f5;
            font-size: 18px;
            font-weight: bold;
            border-top: 2px solid #181512;
            padding: 12px 10px;
        }
        .totals tr.grand .value { font-size: 18px; }
        .totals tr.grand.settled td { color: #166534; border-top: 2px solid #166534; background: #f0fdf4; }

        /* ---------- Payment method chip ---------- */
        .method-chip {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 8px;
            background: #f3f4f6;
            border: 1px solid #e5e7eb;
            color: #374151;
            font-size: 10px;
        }

        /* ---------- Payment terms / bank details strip ---------- */
        .pay-info { width: 100%; margin-top: 24px; }
        .pay-info td { vertical-align: top; width: 50%; }
        .pay-info h3 {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #6b7280;
            margin: 0 0 4px;
            font-weight: bold;
        }
        .pay-info p { margin: 0 0 2px; line-height: 1.5; font-size: 11px; color: #4b5563; }
        .pay-info .tax-note { font-size: 10px; color: #6b7280; }

        /* ---------- Notes ---------- */
        .notes { margin-top: 20px; }
        .notes h3 {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #6b7280;
            margin: 0 0 4px;
            font-weight: bold;
        }
        .notes p { margin: 0; color: #4b5563; line-height: 1.5; }

        /* ---------- Footer ---------- */
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 10px 48px 16px;
            border-top: 1px solid #e5e7eb;
            color: #9ca3af;
            font-size: 10px;
            text-align: center;
        }
    </style>
</head>
<body>
    <table class="header">
        <tr>
            <td class="brand">
                <div class="brand-row">
                    @if ($studio->logoPath())
                        <img class="logo" src="file://{{ $studio->logoPath() }}" alt="{{ $studio->brand_name ?? $studio->name }}">
                    @else
                        <span class="logo-fallback">{{ $studio->brandInitials() }}</span>
                    @endif
                </div>
                <div class="brand-name">{{ $studio->brand_name ?? $studio->name }}</div>
                <div class="brand-meta">
                    @if ($studio->brand_address){{ $studio->brand_address }}<br>@endif
                    @if ($studio->brand_phone){{ $studio->brand_phone }}<br>@endif
                    {{ $studio->email }}
                    @if ($studio->tax_id)<br>Tax ID: {{ $studio->tax_id }}@endif
                </div>
            </td>
            <td class="invoice-title">
                <h1>INVOICE</h1>
                <div class="number">{{ $invoice->number }}</div>
                <div class="status-pill status-{{ $displayStatus }}">{{ $displayLabel }}</div>
            </td>
        </tr>
    </table>

    <table class="meta-section">
        <tr>
            <td class="meta-box">
                <h3>Bill To</h3>
                <p class="name">{{ $invoice->client->name }}</p>
                @if ($invoice->client->company)<p class="company">{{ $invoice->client->company }}</p>@endif
                @if ($invoice->client->email)<p>{{ $invoice->client->email }}</p>@endif
                @if ($invoice->client->phone)<p>{{ $invoice->client->phone }}</p>@endif
                @if ($invoice->client->tax_id)<p>Tax ID: {{ $invoice->client->tax_id }}</p>@endif
            </td>
            <td class="meta-box" style="text-align: right;">
                <h3>Details</h3>
                <p><strong>Issue date:</strong> {{ $invoice->issue_date->format('Y-m-d') }}</p>
                @if ($invoice->due_date)<p><strong>Due date:</strong> {{ $invoice->due_date->format('Y-m-d') }}</p>@endif
                @if ($invoice->payment_terms)<p><strong>Terms:</strong> {{ str_replace('_', ' ', ucfirst($invoice->payment_terms)) }}</p>@endif
                <p><strong>Currency:</strong> {{ $currency }}</p>
            </td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th style="width: 55%;">Description</th>
                <th style="text-align:right;">Qty</th>
                <th style="text-align:right;">Unit Price</th>
                <th style="text-align:right;">Amount</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($invoice->items as $item)
                <tr>
                    <td>{{ $item->description }}</td>
                    <td class="num-cell">{{ rtrim(rtrim(number_format((float) $item->quantity, 2, '.', ''), '0'), '.') }}</td>
                    <td class="num-cell"><span class="currency">{{ $currency }}</span>{{ number_format((float) $item->unit_price, 2) }}</td>
                    <td class="num-cell"><span class="currency">{{ $currency }}</span>{{ number_format($item->total(), 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td>{{ $invoice->description ?: "Invoice {$invoice->number}" }}</td>
                    <td class="num-cell">1</td>
                    <td class="num-cell"><span class="currency">{{ $currency }}</span>{{ number_format((float) $invoice->amount, 2) }}</td>
                    <td class="num-cell"><span class="currency">{{ $currency }}</span>{{ number_format((float) $invoice->amount, 2) }}</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="totals">
        <tr>
            <td class="label">Subtotal</td>
            <td class="value"><span class="currency">{{ $currency }}</span>{{ number_format($invoice->subtotal(), 2) }}</td>
        </tr>
        @if ((float) $invoice->discount > 0)
            <tr>
                <td class="label">Discount</td>
                <td class="value"><span class="currency">{{ $currency }}</span>&minus;{{ number_format($invoice->discountAmount(), 2) }}</td>
            </tr>
        @endif
        @unless ($invoice->tax_exempt)
            @if ((float) $invoice->tax_rate > 0)
                <tr>
                    <td class="label">Tax ({{ rtrim(rtrim(number_format((float) $invoice->tax_rate, 2, '.', ''), '0'), '.') }}%)</td>
                    <td class="value"><span class="currency">{{ $currency }}</span>{{ number_format($invoice->taxAmount(), 2) }}</td>
                </tr>
            @endif
        @else
            <tr>
                <td class="label">Tax (exempt / reverse charge)</td>
                <td class="value"><span class="currency">{{ $currency }}</span>0.00</td>
            </tr>
        @endunless
        <tr>
            <td class="label">Total</td>
            <td class="value"><span class="currency">{{ $currency }}</span>{{ number_format((float) $invoice->amount, 2) }}</td>
        </tr>
        <tr>
            <td class="label">Paid</td>
            <td class="value"><span class="currency">{{ $currency }}</span>{{ number_format($paid, 2) }}</td>
        </tr>
        <tr class="grand {{ $balance <= 0 ? 'settled' : '' }}">
            <td>Balance Due</td>
            <td class="value"><span class="currency">{{ $currency }}</span>{{ number_format($balance, 2) }}</td>
        </tr>
    </table>

    <table class="pay-info">
        <tr>
            <td>
                @if ($invoice->payment_terms)
                    <h3>Payment Terms</h3>
                    <p>{{ str_replace('_', ' ', ucfirst($invoice->payment_terms)) }} — due {{ $invoice->due_date?->format('Y-m-d') ?? 'on receipt' }}.</p>
                @endif
                @if ($invoice->tax_exempt)
                    <p class="tax-note">Tax exempt / reverse charge applies.</p>
                @endif
            </td>
            <td>
                @if ($invoice->payment_method || $invoice->payment_details)
                    <h3>Payable In{{ $invoice->payment_method ? ' — '.$invoice->payment_method : '' }}</h3>
                    @if ($invoice->payment_details)
                        <p>{{ $invoice->payment_details }}</p>
                    @endif
                @elseif ($studio->bank_details)
                    <h3>Payment Details</h3>
                    <p>{{ $studio->bank_details }}</p>
                @endif
            </td>
        </tr>
    </table>

    @if ($invoice->payments->isNotEmpty())
        <table class="items" style="margin-top: 26px;">
            <thead>
                <tr>
                    <th>Payment History</th>
                    <th>Method</th>
                    <th style="text-align:right;">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($invoice->payments as $payment)
                    <tr>
                        <td>{{ $payment->paid_on->format('Y-m-d') }}</td>
                        <td>
                            @if ($payment->method)
                                <span class="method-chip">{{ $payment->method }}</span>
                            @else
                                &mdash;
                            @endif
                        </td>
                        <td class="num-cell"><span class="currency">{{ $currency }}</span>{{ number_format((float) $payment->amount, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    @if ($invoice->notes)
        <div class="notes">
            <h3>Notes</h3>
            <p>{{ $invoice->notes }}</p>
        </div>
    @endif

    <div class="footer">
        {{ $studio->brand_name ?? $studio->name }} — {{ $studio->email }}@if($studio->brand_phone) · {{ $studio->brand_phone }}@endif
        @if ($studio->tax_id) · Tax ID: {{ $studio->tax_id }}@endif
        · Thank you for your business.
    </div>
</body>
</html>

@extends('portal.layouts.app')

@section('title', 'Invoice '.$invoice->number)

@section('content')
    @php
        $currency = $invoice->currency_code;
    @endphp

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <div>
            <h4 class="mb-0 fw-semibold">Invoice {{ $invoice->number }}</h4>
            <p class="text-muted mb-0">
                <x-status-badge :status="$invoice->displayStatus()" />
                @if ($invoice->due_date)
                    <span class="ms-2">
                        Due {{ $invoice->due_date->format('M j, Y') }}
                        @if ($invoice->isOverdue())
                            ({{ $invoice->due_date->diffForHumans() }})
                        @endif
                    </span>
                @endif
            </p>
        </div>
        <a href="{{ route('portal.invoices.index') }}" class="btn btn-light">
            <i class="icofont-arrow-left me-1"></i> All invoices
        </a>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Details</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Description</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Unit</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($invoice->items as $item)
                                    <tr>
                                        <td>{{ $item->description }}</td>
                                        <td class="text-center">{{ rtrim(rtrim(number_format($item->quantity, 2), '0'), '.') }}</td>
                                        <td class="text-end">{{ number_format($item->unit_price, 2) }}</td>
                                        <td class="text-end">{{ number_format($item->total(), 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td>{{ $invoice->description ?: 'Services rendered' }}</td>
                                        <td class="text-center">1</td>
                                        <td class="text-end">{{ number_format($invoice->amount, 2) }}</td>
                                        <td class="text-end">{{ number_format($invoice->amount, 2) }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end text-muted">Subtotal</td>
                                    <td class="text-end">{{ $currency }} {{ number_format($invoice->subtotal(), 2) }}</td>
                                </tr>
                                @if ($invoice->discountAmount() > 0)
                                    <tr>
                                        <td colspan="3" class="text-end text-muted">Discount</td>
                                        <td class="text-end">-{{ $currency }} {{ number_format($invoice->discountAmount(), 2) }}</td>
                                    </tr>
                                @endif
                                @if ($invoice->taxAmount() > 0)
                                    <tr>
                                        <td colspan="3" class="text-end text-muted">Tax ({{ rtrim(rtrim(number_format($invoice->tax_rate, 2), '0'), '.') }}%)</td>
                                        <td class="text-end">{{ $currency }} {{ number_format($invoice->taxAmount(), 2) }}</td>
                                    </tr>
                                @endif
                                <tr class="fw-semibold">
                                    <td colspan="3" class="text-end">Total</td>
                                    <td class="text-end">{{ $currency }} {{ number_format($invoice->amount, 2) }}</td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-end text-muted">Paid</td>
                                    <td class="text-end">{{ $currency }} {{ number_format($invoice->paidAmount(), 2) }}</td>
                                </tr>
                                <tr class="fw-semibold">
                                    <td colspan="3" class="text-end">Balance</td>
                                    <td class="text-end">{{ $currency }} {{ number_format($invoice->balance(), 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            @if ($invoice->payments->isNotEmpty())
                <div class="card mt-3">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Payment history</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Method</th>
                                        <th class="text-end">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($invoice->payments as $payment)
                                        <tr>
                                            <td>{{ optional($payment->paid_on)->format('M j, Y') ?? '—' }}</td>
                                            <td>{{ ucfirst($payment->method ?? 'manual') }}</td>
                                            <td class="text-end">{{ number_format($payment->amount, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-body text-center">
                    <p class="text-muted mb-1">Amount due</p>
                    <h3 class="fw-semibold mb-3">{{ $currency }} {{ number_format($invoice->balance(), 2) }}</h3>

                    @if ($invoice->isPayable())
                        <form method="POST" action="{{ route('portal.invoices.pay', $invoice) }}">
                            @csrf
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="icofont-credit-card me-1"></i> Pay Now
                            </button>
                        </form>
                        <p class="text-muted fs-12 mb-0 mt-2">
                            You'll be taken to a secure checkout page.
                        </p>
                    @else
                        <span class="badge bg-success-subtle text-success">Settled</span>
                    @endif
                </div>
            </div>

            @if ($invoice->payment_terms || $invoice->notes)
                <div class="card mt-3">
                    <div class="card-body">
                        @if ($invoice->payment_terms)
                            <p class="text-muted fs-12 mb-1">Payment terms</p>
                            <p class="mb-3">{{ $invoice->payment_terms }}</p>
                        @endif
                        @if ($invoice->notes)
                            <p class="text-muted fs-12 mb-1">Notes</p>
                            <p class="mb-0">{{ $invoice->notes }}</p>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

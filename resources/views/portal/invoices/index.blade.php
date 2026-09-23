@extends('portal.layouts.app')

@section('title', 'Invoices')

@section('content')
    @php
        $currency = $client->staff?->currencyCode() ?? 'MAD';
    @endphp

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <div>
            <h4 class="mb-0 fw-semibold">Invoices</h4>
            <p class="text-muted mb-0">Everything {{ $client->staff?->brand_name ?? 'your agency' }} has billed you.</p>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-6 col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <p class="text-muted small mb-1">Outstanding</p>
                    <h4 class="mb-0 fw-semibold">
                        {{ $currency }} {{ number_format($invoices->filter->isPayable()->sum(fn ($i) => $i->balance()), 2) }}
                    </h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <p class="text-muted small mb-1">Paid</p>
                    <h4 class="mb-0 fw-semibold">{{ $invoices->where('status', 'paid')->count() }}</h4>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <p class="text-muted small mb-1">Total invoices</p>
                    <h4 class="mb-0 fw-semibold">{{ $invoices->count() }}</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            @if ($invoices->isEmpty())
                <div class="px-3 py-2">
                    <x-empty-state
                        title="No invoices yet"
                        message="When your agency bills you, the invoice will appear here."
                        icon="icofont-bill"
                    />
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Invoice</th>
                                <th>Issued</th>
                                <th>Due</th>
                                <th class="text-end">Total</th>
                                <th class="text-end">Balance</th>
                                <th class="text-center">Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($invoices as $invoice)
                                <tr>
                                    <td>
                                        <a href="{{ route('portal.invoices.show', $invoice) }}"
                                           class="text-body fw-medium">{{ $invoice->number }}</a>
                                    </td>
                                    <td>{{ optional($invoice->issue_date)->format('M j, Y') ?? '—' }}</td>
                                    <td>{{ optional($invoice->due_date)->format('M j, Y') ?? '—' }}</td>
                                    <td class="text-end">{{ number_format($invoice->amount, 2) }}</td>
                                    <td class="text-end">{{ number_format($invoice->balance(), 2) }}</td>
                                    <td class="text-center"><x-status-badge :status="$invoice->displayStatus()" /></td>
                                    <td class="text-end">
                                        @if ($invoice->isPayable())
                                            <form method="POST" action="{{ route('portal.invoices.pay', $invoice) }}">
                                                @csrf
                                                <button type="submit" class="btn btn-primary btn-sm">
                                                    <i class="icofont-credit-card me-1"></i> Pay Now
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-muted fs-12">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection

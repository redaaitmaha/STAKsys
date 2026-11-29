@extends('portal.layouts.app')

@section('title', 'Dashboard')

@section('content')
    @php
        $agency = $client->staff;
        $agencyName = $agency?->brand_name ?? $agency?->name ?? config('app.name', 'STAK');
        $currency = $agency?->currencyCode() ?? 'MAD';
        $paidInvoices = $invoices->where('status', 'paid');
        $outstandingInvoices = $invoices->filter(fn ($invoice) => $invoice->isPayable());
    @endphp

    {{-- Welcome header --}}
    <div class="card mb-4">
        <div class="card-body d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <img src="{{ $client->avatarUrl() }}" alt="" class="thumb-lg rounded-circle">
                <div>
                    <h4 class="mb-0 fw-semibold">Welcome back, {{ $client->name }}</h4>
                    <p class="text-muted mb-0">
                        Your workspace with {{ $agencyName }}
                    </p>
                </div>
            </div>

            @if ($unreadMessages > 0)
                <a href="{{ route('portal.messages.index') }}" class="btn btn-primary">
                    <i class="icofont-envelope me-1"></i>
                    {{ $unreadMessages }} unread message{{ $unreadMessages !== 1 ? 's' : '' }}
                </a>
            @endif
        </div>
    </div>

    {{-- Headline numbers --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="icofont-coins fs-24 text-warning d-block mb-2"></i>
                    <h4 class="mb-0 fw-semibold">{{ $currency }} {{ number_format($outstandingTotal, 2) }}</h4>
                    <p class="text-muted small mb-0">Outstanding</p>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="icofont-check-circled fs-24 text-success d-block mb-2"></i>
                    <h4 class="mb-0 fw-semibold">{{ $paidInvoices->count() }}</h4>
                    <p class="text-muted small mb-0">Paid invoices</p>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="icofont-briefcase fs-24 text-primary d-block mb-2"></i>
                    <h4 class="mb-0 fw-semibold">{{ $projects->count() }}</h4>
                    <p class="text-muted small mb-0">Projects</p>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="icofont-envelope fs-24 text-info d-block mb-2"></i>
                    <h4 class="mb-0 fw-semibold">{{ $unreadMessages }}</h4>
                    <p class="text-muted small mb-0">Unread messages</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title mb-0">Outstanding invoices</h5>
                    <a href="{{ route('portal.invoices.index') }}" class="text-primary fs-12">View all</a>
                </div>
                <div class="card-body p-0">
                    @if ($outstandingInvoices->isEmpty())
                        <div class="text-center text-muted py-5">
                            <i class="icofont-check-circled fs-24 d-block mb-2"></i>
                            Nothing outstanding — you're all paid up.
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Invoice</th>
                                        <th>Due</th>
                                        <th class="text-end">Balance</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($outstandingInvoices as $invoice)
                                        <tr>
                                            <td>
                                                <a href="{{ route('portal.invoices.show', $invoice) }}"
                                                   class="text-body fw-medium">{{ $invoice->number }}</a>
                                                <x-status-badge :status="$invoice->displayStatus()" />
                                            </td>
                                            <td>{{ optional($invoice->due_date)->format('M j, Y') ?? '—' }}</td>
                                            <td class="text-end">{{ number_format($invoice->balance(), 2) }}</td>
                                            <td class="text-end">
                                                <form method="POST" action="{{ route('portal.invoices.pay', $invoice) }}">
                                                    @csrf
                                                    <button type="submit" class="btn btn-primary btn-sm">
                                                        <i class="icofont-credit-card me-1"></i> Pay Now
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title mb-0">Your projects</h5>
                </div>
                <div class="card-body p-0">
                    @forelse ($projects as $project)
                        <div class="d-flex align-items-center justify-content-between gap-2 px-3 py-3 border-bottom">
                            <div class="min-w-0">
                                <p class="fw-medium mb-0 text-truncate">{{ $project->name }}</p>
                                <p class="text-muted small mb-0">
                                    {{ optional($project->starts_on)->format('M j, Y') ?? 'Not scheduled' }}
                                </p>
                            </div>
                            <x-status-badge :status="$project->status" />
                        </div>
                    @empty
                        <div class="text-center text-muted py-5">
                            <i class="icofont-briefcase fs-24 d-block mb-2"></i>
                            No projects yet.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

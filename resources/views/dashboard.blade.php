<x-app-layout>
    @section('title', 'Dashboard')

    <style>
        /* Interactive dashboard cards: lift + accent glow + icon nudge on hover */
        .dash-stat {
            text-decoration: none;
            transition: transform .25s cubic-bezier(.2,.8,.2,1), box-shadow .25s ease-out;
            will-change: transform;
        }
        .dash-stat:hover {
            transform: translateY(-4px);
            box-shadow:
                0 0 0 1px color-mix(in srgb, var(--dash-accent) 35%, transparent),
                0 14px 32px -12px color-mix(in srgb, var(--dash-accent) 55%, transparent) !important;
        }
        .dash-stat .dash-stat-icon {
            transition: transform .25s cubic-bezier(.2,.8,.2,1), background-color .25s ease-out;
        }
        .dash-stat:hover .dash-stat-icon {
            transform: scale(1.08) rotate(-3deg);
            background-color: color-mix(in srgb, var(--dash-accent) 18%, transparent) !important;
        }
        .dash-stat .dash-stat-arrow {
            position: absolute;
            top: 10px;
            right: 12px;
            font-size: 12px;
            color: var(--dash-accent);
            opacity: 0;
            transform: translateX(-4px);
            transition: opacity .25s ease-out, transform .25s ease-out;
        }
        .dash-stat:hover .dash-stat-arrow {
            opacity: .85;
            transform: translateX(0);
        }
        /* Table cards below: gentle lift + header link slide */
        .dash-table-card {
            transition: transform .25s cubic-bezier(.2,.8,.2,1), box-shadow .25s ease-out;
        }
        .dash-table-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 1px 2px rgba(16,24,40,.05), 0 16px 36px -16px rgba(16,24,40,.18);
        }
        .dash-table-card .card-header a {
            transition: color .2s ease-out, transform .2s ease-out;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .dash-table-card:hover .card-header a {
            color: #e85416 !important;
            transform: translateX(2px);
        }
        @media (prefers-reduced-motion: reduce) {
            .dash-stat, .dash-stat .dash-stat-icon, .dash-stat .dash-stat-arrow,
            .dash-table-card, .dash-table-card .card-header a {
                transition: none !important;
            }
            .dash-stat:hover, .dash-table-card:hover { transform: none !important; }
        }
    </style>

    <x-slot name="header">
        <h4 class="mb-0 fw-semibold">Dashboard</h4>
        <p class="text-muted mb-0">Overview of your business.</p>
    </x-slot>

    @php
        $hasTrend = array_sum($revenueTrend) > 0;
        $trendMax = $hasTrend ? max($revenueTrend) : 1;
        $trendCount = count($revenueTrend);
        $trendPoints = collect($revenueTrend)->map(fn ($v, $i) => ($i * (100 / max($trendCount - 1, 1))) . ',' . (24 - ($v / $trendMax) * 20))->implode(' ');
    @endphp

    <div
        x-data="{ loading: true }"
        x-init="setTimeout(() => loading = false, 500)"
    >
        <div x-show="loading">
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-5 g-3 mb-4">
                <div class="col"><x-skeleton variant="stat-card" /></div>
                <div class="col"><x-skeleton variant="stat-card" /></div>
                <div class="col"><x-skeleton variant="stat-card" /></div>
                <div class="col"><x-skeleton variant="stat-card" /></div>
                <div class="col"><x-skeleton variant="stat-card" /></div>
            </div>
            <div class="row g-3 mb-4">
                <div class="col-lg-6"><x-skeleton variant="card" count="2" /></div>
                <div class="col-lg-6"><x-skeleton variant="card" count="2" /></div>
            </div>
            <div class="row g-3 mb-4">
                <div class="col-12"><x-skeleton variant="card" /></div>
            </div>
        </div>

        <div x-show="!loading" x-cloak>
            @if ($staxInsight)
                <x-stax-insight :insight="$staxInsight" />
            @endif

            @if ($dueSoonInvoices->isNotEmpty())
                <div
                    x-data="{ dismissed: false }"
                    x-show="!dismissed"
                    x-cloak
                    class="alert alert-warning alert-dismissible fade show d-flex align-items-center gap-2 mb-4"
                    role="alert"
                >
                    <i class="icofont-clock-time fs-5"></i>
                    <div class="flex-grow-1">
                        <strong>{{ $dueSoonInvoices->count() }}</strong> invoice{{ $dueSoonInvoices->count() !== 1 ? 's' : '' }} due within 5 days —
                        <a href="{{ route('invoices.index', ['status' => 'due_soon']) }}" class="alert-link text-decoration-underline">View due invoices</a>
                    </div>
                    <button type="button" class="btn-close" @click="dismissed = true" aria-label="Close"></button>
                </div>
            @endif

            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-5 g-3 mb-4">
                <div class="col">
                    <a href="{{ route('clients.index') }}" class="card h-100 border-0 dash-stat d-block position-relative"
                       style="--dash-accent: #6366f1; box-shadow: 0 1px 2px rgba(16,24,40,.05), 0 8px 24px -12px rgba(99,102,241,.35);">
                        <i class="icofont-arrow-right dash-stat-arrow"></i>
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="mb-0 fw-semibold fs-14" style="color: #6366f1;">Total Clients</p>
                                    <h3 class="mt-2 mb-0 fw-bold text-dark">{{ number_format($stats['clients']) }}</h3>
                                </div>
                                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 dash-stat-icon"
                                     style="width: 60px; height: 60px; background: rgba(99,102,241,0.12); border: 1px solid rgba(99,102,241,0.3);">
                                    <i class="icofont-users h4 mb-0" style="color: #6366f1;"></i>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col">
                    <a href="{{ route('projects.index', ['status' => 'active']) }}" class="card h-100 border-0 dash-stat d-block position-relative"
                       style="--dash-accent: #0ea5e9; box-shadow: 0 1px 2px rgba(16,24,40,.05), 0 8px 24px -12px rgba(14,165,233,.35);">
                        <i class="icofont-arrow-right dash-stat-arrow"></i>
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="mb-0 fw-semibold fs-14" style="color: #0ea5e9;">Active Projects</p>
                                    <h3 class="mt-2 mb-0 fw-bold text-dark">{{ number_format($stats['active_projects']) }}</h3>
                                </div>
                                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 dash-stat-icon"
                                     style="width: 60px; height: 60px; background: rgba(14,165,233,0.12); border: 1px solid rgba(14,165,233,0.3);">
                                    <i class="icofont-briefcase h4 mb-0" style="color: #0ea5e9;"></i>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col">
                    <a href="{{ route('tasks.index', ['status' => 'open']) }}" class="card h-100 border-0 dash-stat d-block position-relative"
                       style="--dash-accent: #f59e0b; box-shadow: 0 1px 2px rgba(16,24,40,.05), 0 8px 24px -12px rgba(245,158,11,.35);">
                        <i class="icofont-arrow-right dash-stat-arrow"></i>
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="mb-0 fw-semibold fs-14" style="color: #f59e0b;">Open Tasks</p>
                                    <h3 class="mt-2 mb-0 fw-bold text-dark">{{ number_format($stats['open_tasks']) }}</h3>
                                </div>
                                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 dash-stat-icon"
                                     style="width: 60px; height: 60px; background: rgba(245,158,11,0.12); border: 1px solid rgba(245,158,11,0.3);">
                                    <i class="icofont-tasks h4 mb-0" style="color: #f59e0b;"></i>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col">
                    <a href="{{ route('invoices.index', ['status' => 'overdue']) }}" class="card h-100 border-0 dash-stat d-block position-relative"
                       style="--dash-accent: #ef4444; box-shadow: 0 1px 2px rgba(16,24,40,.05), 0 8px 24px -12px rgba(239,68,68,.35);">
                        <i class="icofont-arrow-right dash-stat-arrow"></i>
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="mb-0 fw-semibold fs-14" style="color: #ef4444;">Outstanding</p>
                                    <h3 class="mt-2 mb-0 fw-bold text-dark">{{ number_format($stats['outstanding_total'], 2) }}</h3>
                                    <p class="text-muted fs-12 mb-0">{{ $stats['outstanding_invoices'] }} unpaid invoice(s)</p>
                                </div>
                                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 dash-stat-icon"
                                     style="width: 60px; height: 60px; background: rgba(239,68,68,0.12); border: 1px solid rgba(239,68,68,0.3);">
                                    <i class="icofont-warning-alt h4 mb-0" style="color: #ef4444;"></i>
                                </div>
                            </div>
                            @if ($stats['disputed_invoices'] > 0)
                                <div class="border-top pt-2 mt-2">
                                    <span class="badge" style="background: rgba(239,68,68,0.1); color: #ef4444;">
                                        <i class="icofont-question-circle me-1"></i>{{ $stats['disputed_invoices'] }} disputed ({{ number_format($stats['disputed_total'], 2) }}) still owed
                                    </span>
                                </div>
                            @endif
                        </div>
                    </a>
                </div>
                <div class="col">
                    <a href="{{ route('payments.index') }}" class="card h-100 border-0 dash-stat d-block position-relative"
                       style="--dash-accent: #e85416; background: linear-gradient(135deg, #ffffff 0%, rgba(232, 84, 22, 0.07) 100%); box-shadow: 0 0 0 1px rgba(232, 84, 22, 0.25), 0 8px 24px -12px rgba(232, 84, 22, 0.35);">
                        <i class="icofont-arrow-right dash-stat-arrow"></i>
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="mb-0 fw-semibold fs-14" style="color: #e85416;">Total Revenue</p>
                                    <h3 class="mt-2 mb-0 fw-bold text-dark">{{ number_format($stats['revenue'], 2) }}</h3>
                                    @if ($stats['revenue'] > 0)
                                        <p class="text-muted fs-12 mb-0">Received from paid invoices</p>
                                    @else
                                        <p class="text-muted fs-12 mb-0">No payments recorded yet</p>
                                    @endif
                                </div>
                                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 dash-stat-icon"
                                     style="width: 60px; height: 60px; background: rgba(232, 84, 22, 0.12); border: 1px solid rgba(232, 84, 22, 0.3);">
                                    <i class="icofont-money-bag h4 mb-0" style="color: #e85416;"></i>
                                </div>
                            </div>
                            @if ($hasTrend)
                                <div class="mt-auto pt-2" style="color: #e85416;">
                                    <svg width="100%" height="24" viewBox="0 0 100 24" preserveAspectRatio="none">
                                        <polyline points="{{ $trendPoints }}" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" stroke-linecap="round" />
                                    </svg>
                                    <p class="text-muted small mb-0 text-center">7-day payment activity</p>
                                </div>
                            @endif
                        </div>
                    </a>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-12">
                    <x-calendar-week />
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-12">
                    <div class="card dash-table-card">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h5 class="card-title mb-0">Overdue invoices</h5>
                            <a href="{{ route('invoices.index', ['status' => 'overdue']) }}" class="text-primary fs-12">View all <i class="icofont-arrow-right fs-10"></i></a>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Number</th>
                                            <th>Client</th>
                                            <th>Status</th>
                                            <th>Due date</th>
                                            <th class="text-end">Amount</th>
                                            <th class="text-end">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($overdueInvoices as $invoice)
                                            <tr>
                                                <td><a href="{{ route('invoices.show', $invoice) }}" class="text-body fw-medium">{{ $invoice->number }}</a></td>
                                                <td>{{ $invoice->client->name }}</td>
                                                <td><x-status-badge :status="$invoice->displayStatus()" /></td>
                                                <td class="text-danger">
                                                    {{ $invoice->due_date?->format('Y-m-d') }}
                                                    <span class="text-muted">· {{ $invoice->due_date->diffInDays(today()) }} days overdue</span>
                                                </td>
                                                <td class="text-end fw-medium">{{ number_format($invoice->amount, 2) }}</td>
                                                <td class="text-end">
                                                    <a href="{{ route('payments.create', ['invoice_id' => $invoice->id]) }}" class="btn btn-sm btn-primary">
                                                        <i class="icofont-money me-1"></i>Record Payment
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="6" class="text-center text-muted py-4">Nothing overdue.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
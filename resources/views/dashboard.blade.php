<x-app-layout>
    @section('title', 'Dashboard')

    <x-slot name="header">
        <x-ui.page-header title="Dashboard" subtitle="Overview of your business.">
            <x-slot:actions>
                <x-ui.button href="{{ route('clients.index', ['new' => 1]) }}" icon="plus">New Client</x-ui.button>
            </x-slot:actions>
        </x-ui.page-header>
    </x-slot>

    @php
        $hasTrend = array_sum($revenueTrend) > 0;
        $trendMax = $hasTrend ? max($revenueTrend) : 1;
        $trendCount = count($revenueTrend);
        $trendPoints = collect($revenueTrend)->map(fn ($v, $i) => ($i * (100 / max($trendCount - 1, 1))) . ',' . (24 - ($v / $trendMax) * 20))->implode(' ');
        $attentionCount = $overdueInvoices->count() + $dueSoonInvoices->count() + $dueSoonTasks->count() + $unreadMessages;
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

            {{-- What needs my attention today — above the fold. --}}
            @if ($attentionCount > 0)
                <div class="card mb-4 border-warning-subtle">
                    <div class="card-body py-3">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                            <h5 class="card-title mb-0">
                                <i class="icofont-clock-time me-1 text-warning" aria-hidden="true"></i>
                                Needs your attention
                            </h5>
                            <span class="badge rounded-pill text-bg-warning">{{ $attentionCount }}</span>
                        </div>
                        <div class="row g-2">
                            @if ($overdueInvoices->isNotEmpty())
                                <div class="col-md-6 col-xl-3">
                                    <a href="{{ route('invoices.index', ['status' => 'overdue']) }}" class="d-flex align-items-center gap-2 text-body text-decoration-none p-2 rounded attention-item">
                                        <i class="icofont-warning-alt text-danger fs-5" aria-hidden="true"></i>
                                        <span>
                                            <span class="fw-medium d-block">{{ $overdueInvoices->count() }} overdue invoice{{ $overdueInvoices->count() !== 1 ? 's' : '' }}</span>
                                            <span class="text-muted fs-12">Chase payment before they age out</span>
                                        </span>
                                    </a>
                                </div>
                            @endif
                            @if ($dueSoonInvoices->isNotEmpty())
                                <div class="col-md-6 col-xl-3">
                                    <a href="{{ route('invoices.index', ['status' => 'due_soon']) }}" class="d-flex align-items-center gap-2 text-body text-decoration-none p-2 rounded attention-item">
                                        <i class="icofont-clock-time text-warning fs-5" aria-hidden="true"></i>
                                        <span>
                                            <span class="fw-medium d-block">{{ $dueSoonInvoices->count() }} invoice{{ $dueSoonInvoices->count() !== 1 ? 's' : '' }} due within 5 days</span>
                                            <span class="text-muted fs-12">A nudge now avoids a chase later</span>
                                        </span>
                                    </a>
                                </div>
                            @endif
                            @if ($dueSoonTasks->isNotEmpty())
                                <div class="col-md-6 col-xl-3">
                                    <a href="{{ route('tasks.index', ['status' => 'open']) }}" class="d-flex align-items-center gap-2 text-body text-decoration-none p-2 rounded attention-item">
                                        <i class="icofont-tasks text-primary fs-5" aria-hidden="true"></i>
                                        <span>
                                            <span class="fw-medium d-block">{{ $dueSoonTasks->count() }} task{{ $dueSoonTasks->count() !== 1 ? 's' : '' }} due this week</span>
                                            <span class="text-muted fs-12">{{ $dueSoonTasks->first()->title }}</span>
                                        </span>
                                    </a>
                                </div>
                            @endif
                            @if ($unreadMessages > 0)
                                <div class="col-md-6 col-xl-3">
                                    <a href="{{ route('messages.index') }}" class="d-flex align-items-center gap-2 text-body text-decoration-none p-2 rounded attention-item"
                                       x-data="{ count: {{ $unreadMessages }} }"
                                       @stak-attention-bump.window="if ($event.detail.kind === 'unread_messages') count++">
                                        <i class="icofont-envelope text-success fs-5" aria-hidden="true"></i>
                                        <span>
                                            <span class="fw-medium d-block" x-text="count + ' unread message' + (count !== 1 ? 's' : '')">{{ $unreadMessages }} unread message{{ $unreadMessages !== 1 ? 's' : '' }}</span>
                                            <span class="text-muted fs-12">Clients are waiting on a reply</span>
                                        </span>
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-5 g-3 mb-4">
                <div class="col">
                    <x-ui.stat-card label="Total Clients" value="{{ number_format($stats['clients']) }}" icon="users" accent="indigo" href="{{ route('clients.index') }}" />
                </div>
                <div class="col">
                    <x-ui.stat-card label="Active Projects" value="{{ number_format($stats['active_projects']) }}" icon="briefcase" accent="sky" href="{{ route('projects.index', ['status' => 'active']) }}" />
                </div>
                <div class="col">
                    <x-ui.stat-card label="Open Tasks" value="{{ number_format($stats['open_tasks']) }}" icon="tasks" accent="amber" href="{{ route('tasks.index', ['status' => 'open']) }}" />
                </div>
                <div class="col">
                    <x-ui.stat-card
                        label="Outstanding"
                        value="{{ number_format($stats['outstanding_total'], 2) }}"
                        hint="{{ $stats['outstanding_invoices'] }} unpaid invoice(s)"
                        icon="warning-alt"
                        accent="red"
                        href="{{ route('invoices.index', ['status' => 'overdue']) }}"
                    >
                        @if ($stats['disputed_invoices'] > 0)
                            <x-slot:extra>
                                <span class="badge" style="background: color-mix(in srgb, var(--stak-danger, #ef4444) 10%, transparent); color: var(--stak-danger, #ef4444);">
                                    <i class="icofont-question-circle me-1" aria-hidden="true"></i>{{ $stats['disputed_invoices'] }} disputed ({{ number_format($stats['disputed_total'], 2) }}) still owed
                                </span>
                            </x-slot:extra>
                        @endif
                    </x-ui.stat-card>
                </div>
                <div class="col">
                    <x-ui.stat-card
                        label="Total Revenue"
                        value="{{ number_format($stats['revenue'], 2) }}"
                        :hint="$stats['revenue'] > 0 ? 'Received from paid invoices' : 'No payments recorded yet'"
                        icon="money-bag"
                        accent="orange"
                        href="{{ route('payments.index') }}"
                    >
                        @if ($hasTrend)
                            <x-slot:trend>
                                <svg width="100%" height="24" viewBox="0 0 100 24" preserveAspectRatio="none" aria-hidden="true">
                                    <polyline points="{{ $trendPoints }}" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" stroke-linecap="round" />
                                </svg>
                                <p class="text-muted small mb-0 text-center">7-day payment activity</p>
                            </x-slot:trend>
                        @endif
                    </x-ui.stat-card>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-12">
                    <x-calendar-week />
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h5 class="card-title mb-0">Overdue invoices</h5>
                            <a href="{{ route('invoices.index', ['status' => 'overdue']) }}" class="text-primary fs-12">View all <i class="icofont-arrow-right fs-10" aria-hidden="true"></i></a>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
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
                                                    <a href="{{ route('payments.index', ['invoice_id' => $invoice->id, 'new' => 1]) }}" class="btn btn-sm btn-primary">
                                                        <i class="icofont-money me-1" aria-hidden="true"></i>Record Payment
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="6"><x-empty-state title="Nothing overdue" message="Every invoice is on schedule." icon="icofont-check-circled" compact /></td></tr>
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

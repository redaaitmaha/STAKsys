<x-app-layout>
    @section('title', 'Invoices')

    <x-slot name="header">
        <x-ui.page-header title="Invoices" subtitle="Money you've billed.">
            <x-slot name="actions">
                <div class="dropdown">
                    <x-ui.button variant="secondary" class="dropdown-toggle" data-bs-toggle="dropdown" role="button" aria-expanded="false">
                        <i class="icofont-external me-1" aria-hidden="true"></i> Export
                    </x-ui.button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="{{ route('export.invoices') }}">
                                <i class="icofont-file-excel me-2" aria-hidden="true"></i>Export CSV
                            </a>
                        </li>
                    </ul>
                </div>

                <x-ui.button icon="plus" :href="route('invoices.creator')">
                    New Invoice
                </x-ui.button>
            </x-slot>
        </x-ui.page-header>
    </x-slot>

    <x-ui.card flush>
        <div class="p-3 border-bottom">
            <form method="GET" action="{{ route('invoices.index') }}" class="d-flex flex-wrap gap-2">
                <label for="invoice-search" class="visually-hidden">Search invoices</label>
                <input id="invoice-search" type="search" name="search" value="{{ request('search') }}"
                       placeholder="Search invoices..." class="form-control" style="max-width: 280px;">
                <label for="invoice-status-filter" class="visually-hidden">Filter by status</label>
                <select id="invoice-status-filter" name="status" class="form-select" style="max-width: 180px;">
                    <option value="">All statuses</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
                <x-ui.button variant="secondary" type="submit" icon="filter">Filter</x-ui.button>
            </form>
        </div>

        <div x-data="{ loading: true }" x-init="setTimeout(() => loading = false, 500)">
            <div x-show="loading" class="p-3"><x-skeleton variant="table-row" count="6" /></div>
            <div x-show="!loading" x-cloak>
                @if ($invoices->isEmpty())
                    <div class="p-3">
                        <x-empty-state title="No invoices yet" message="Create your first invoice to get paid for your work." icon="icofont-bill" actionRoute="{{ route('invoices.creator') }}" actionLabel="+ New Invoice" />
                    </div>
                @else
                    <x-ui.table>
                        <x-slot name="head">
                            <th>Number</th>
                            <th>Client</th>
                            <th>Status</th>
                            <th>Issued</th>
                            <th>Due</th>
                            <th class="text-end">Amount</th>
                            <th class="text-end">Paid</th>
                            <th class="text-end">Balance</th>
                            <th class="text-end">Actions</th>
                        </x-slot>
                        <x-slot name="body">
                            @foreach ($invoices as $invoice)
                                @php $paid = (float) ($invoice->payments_sum_amount ?? 0); $balance = (float) $invoice->amount - $paid; $displayStatus = $invoice->displayStatus(); @endphp
                                <tr>
                                    <td><a href="{{ route('invoices.show', $invoice) }}" class="text-body fw-medium">{{ $invoice->number }}</a></td>
                                    <td>
                                        <a href="{{ route('invoices.show', $invoice) }}" class="text-body">{{ $invoice->client->name }}</a>
                                    </td>
                                    <td><x-status-badge :status="$displayStatus" /></td>
                                    <td>{{ $invoice->issue_date->format('Y-m-d') }}</td>
                                    <td>{{ $invoice->due_date?->format('Y-m-d') ?? '—' }}</td>
                                    <td class="text-end">{{ number_format($invoice->amount, 2) }}</td>
                                    <td class="text-end text-success">{{ number_format($paid, 2) }}</td>
                                    <td class="text-end fw-medium">{{ number_format($balance, 2) }}</td>
                                    <x-table-actions
                                        :viewRoute="route('invoices.show', $invoice)"
                                        :editRoute="route('invoices.edit', $invoice)"
                                        :deleteRoute="route('invoices.destroy', $invoice)"
                                        :pdfRoute="route('invoices.pdf', $invoice)"
                                        :name="$invoice->number"
                                    />
                                </tr>
                            @endforeach
                        </x-slot>
                    </x-ui.table>
                @endif
            </div>
        </div>

        @if (! $invoices->isEmpty())
            <x-slot name="footer">
                {{ $invoices->links() }}
            </x-slot>
        @endif
    </x-ui.card>
</x-app-layout>

<x-app-layout>
    @section('title', 'Invoices')

    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <h4 class="mb-0 fw-semibold">Invoices</h4>
                <p class="text-muted mb-0">Money you've billed.</p>
            </div>
            <div class="d-flex gap-2">
                <div class="dropdown">
                    <button type="button" class="btn btn-light border dropdown-toggle" data-bs-toggle="dropdown" role="button">
                        <i class="icofont-file-export me-1"></i> Export <span class="caret"></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('export.invoices') }}"><i class="icofont-file-csv me-2"></i>Export CSV</a></li>
                    </ul>
                </div>
                <a href="{{ route('invoices.creator') }}" class="btn btn-outline-primary">
                    <i class="icofont-file-alt me-1"></i> Creator
                </a>
                <button type="button" class="btn btn-primary" onclick="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'createInvoice'}))">
                    <i class="icofont-plus me-1"></i> New Invoice
                </button>
            </div>
        </div>
    </x-slot>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body p-0">
                    <div class="p-3 border-bottom">
                        <form method="GET" action="{{ route('invoices.index') }}" class="d-flex flex-wrap gap-2">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search invoices..."
                                   class="form-control" style="max-width: 280px;">
                            <select name="status" class="form-select" style="max-width: 180px;">
                                <option value="">All statuses</option>
                                @foreach ($statuses as $status)
                                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-light" type="submit"><i class="icofont-filter" aria-hidden="true"></i> Filter</button>
                        </form>
                    </div>

                    <div x-data="{ loading: true }" x-init="setTimeout(() => loading = false, 500)">
                        <div x-show="loading" class="p-3"><x-skeleton variant="table-row" count="6" /></div>
                        <div x-show="!loading" x-cloak>
                            @if ($invoices->isEmpty())
                                <div class="p-3">
                                    <x-empty-state title="No invoices yet" message="Create your first invoice to get paid for your work." icon="icofont-bill" trigger="createInvoice" actionLabel="+ New Invoice" />
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Number</th><th>Client</th><th>Status</th><th>Issued</th><th>Due</th>
                                                <th class="text-end">Amount</th><th class="text-end">Paid</th><th class="text-end">Balance</th>
                                                <th class="text-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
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
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                @if (! $invoices->isEmpty())
                    <div class="card-footer bg-transparent">{{ $invoices->links() }}</div>
                @endif
            </div>
        </div>
    </div>

    <x-modal name="createInvoice" title="Create Invoice" size="lg" :open="(bool) $errors->any()" :dismissible="true">
        <form id="create-invoice-form" method="POST" action="{{ route('invoices.store') }}" x-data="{
            amount: @js((string) old('amount', '')), issueDate: @js((string) old('issue_date', now()->format('Y-m-d'))), dueDate: @js((string) old('due_date', '')), amountTouched: false, dueTouched: false,
            get amountError() { if (this.amount === '') return 'Amount is required.'; const n = Number(this.amount); if (Number.isNaN(n)) return 'Amount must be a number.'; if (n <= 0) return 'Amount must be greater than 0.'; return ''; },
            get dueDateError() { if (!this.dueDate) return ''; if (this.issueDate && this.dueDate < this.issueDate) return 'Due date cannot be before the issue date.'; return ''; },
        }">
            @csrf
            @include('invoices.partials.form')
        </form>
        <x-slot name="footer">
            <button type="button" class="btn btn-light" @click="$dispatch('close-modal', 'createInvoice')">Cancel</button>
            <x-ui.submit-button form="create-invoice-form" label="Save Invoice" />
        </x-slot>
    </x-modal>
</x-app-layout>
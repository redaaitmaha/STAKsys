<x-app-layout>
    @section('title', 'Payments')

    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <h4 class="mb-0 fw-semibold">Payments</h4>
                <p class="text-muted mb-0">Money received.</p>
            </div>
            <div class="d-flex gap-2">
                <div class="dropdown">
                    <button type="button" class="btn btn-light border dropdown-toggle" data-bs-toggle="dropdown" role="button">
                        <i class="icofont-external me-1"></i> Export <span class="caret"></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('export.payments') }}"><i class="icofont-file-excel me-2"></i>Export CSV</a></li>
                    </ul>
                </div>
                <button type="button" class="btn btn-primary" onclick="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'createPayment'}))">
                    <i class="icofont-plus me-1"></i> Record Payment
                </button>
            </div>
        </div>
    </x-slot>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body p-0">
                    <div x-data="{ loading: true }" x-init="setTimeout(() => loading = false, 500)">
                        <div x-show="loading" class="p-3"><x-skeleton variant="table-row" count="6" /></div>
                        <div x-show="!loading" x-cloak>
                    @if ($payments->isEmpty())
                        <div class="p-3">
                            <x-empty-state title="No payments recorded" message="Record a payment to start tracking money received." icon="icofont-credit-card" trigger="createPayment" actionLabel="+ Record Payment" />
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Paid on</th><th>Invoice</th><th>Client</th><th>Method</th><th class="text-end">Amount</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($payments as $payment)
                                        <tr>
                                            <td>{{ $payment->paid_on->format('Y-m-d') }}</td>
                                            <td><a href="{{ route('invoices.show', $payment->invoice) }}" class="text-body fw-medium">{{ $payment->invoice->number }}</a></td>
                                            <td>{{ $payment->invoice->client->name }}</td>
                                            <td>{{ $payment->method ?? '—' }}</td>
                                            <td class="text-end fw-medium text-success">{{ number_format($payment->amount, 2) }}</td>
                                            <x-table-actions
                                                :viewRoute="route('payments.show', $payment)"
                                                :editRoute="route('payments.edit', $payment)"
                                                :deleteRoute="route('payments.destroy', $payment)"
                                                :name="'payment of ' . number_format($payment->amount, 2)"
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
                @if (! $payments->isEmpty())
                    <div class="card-footer bg-transparent">{{ $payments->links() }}</div>
                @endif
            </div>
        </div>
    </div>

    <x-modal name="createPayment" title="Record Payment" size="lg" :open="request()->boolean('new') || (bool) $errors->any()" :dismissible="true">
        <form id="create-payment-form" method="POST" action="{{ route('payments.store') }}" x-data="{
            amount: @js((string) old('amount', '')), paidOn: @js((string) old('paid_on', now()->format('Y-m-d'))), amountTouched: false, paidOnTouched: false,
            get amountError() { if (this.amount === '') return 'Amount is required.'; const n = Number(this.amount); if (Number.isNaN(n)) return 'Amount must be a number.'; if (n <= 0) return 'Amount must be greater than 0.'; return ''; },
            get paidOnError() { if (!this.paidOn) return 'Payment date is required.'; const today = new Date().toISOString().slice(0,10); if (this.paidOn > today) return 'Payment date cannot be in the future.'; return ''; },
        }">
            @csrf
            @include('payments.partials.form')
        </form>
        <x-slot name="footer">
            <button type="button" class="btn btn-light" @click="$dispatch('close-modal', 'createPayment')">Cancel</button>
            <x-ui.submit-button form="create-payment-form" label="Save Payment" />
        </x-slot>
    </x-modal>
</x-app-layout>
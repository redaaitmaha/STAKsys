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
                        <i class="icofont-file-export me-1"></i> Export <span class="caret"></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('export.payments') }}"><i class="icofont-file-csv me-2"></i>Export CSV</a></li>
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
                @if (! $payments->isEmpty())
                    <div class="card-footer bg-transparent">{{ $payments->links() }}</div>
                @endif
            </div>
        </div>
    </div>

    <x-modal name="createPayment" title="Record Payment" size="lg" :open="(bool) $errors->any()" :dismissible="true">
        <form id="create-payment-form" method="POST" action="{{ route('payments.store') }}" x-data="{
            amount: @js((string) old('amount', '')), paidOn: @js((string) old('paid_on', now()->format('Y-m-d'))), amountTouched: false, paidOnTouched: false,
            get amountError() { if (this.amount === '') return 'Amount is required.'; const n = Number(this.amount); if (Number.isNaN(n)) return 'Amount must be a number.'; if (n <= 0) return 'Amount must be greater than 0.'; return ''; },
            get paidOnError() { if (!this.paidOn) return 'Payment date is required.'; const today = new Date().toISOString().slice(0,10); if (this.paidOn > today) return 'Payment date cannot be in the future.'; return ''; },
        }">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="invoice_id" class="form-label">Invoice <span class="text-danger">*</span></label>
                    <select id="invoice_id" name="invoice_id" required class="form-select @error('invoice_id') is-invalid @enderror">
                        <option value="">Select an invoice</option>
                        @foreach ($invoices as $invoice)
                            <option value="{{ $invoice->id }}" @selected(old('invoice_id', request('invoice_id')) == $invoice->id)>
                                {{ $invoice->number }} — {{ $invoice->client->name }} ({{ number_format($invoice->amount, 2) }})
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('invoice_id')" />
                </div>
                <div class="col-md-6">
                    <label for="amount" class="form-label">Amount <span class="text-danger">*</span></label>
                    <input id="amount" name="amount" type="number" step="0.01" min="0.01" value="{{ old('amount') }}" required autofocus
                           x-model="amount" @input="amountTouched = true" class="form-control"
                           :class="(amountTouched && amountError) || {{ $errors->has('amount') ? 'true' : 'false' }} ? 'is-invalid' : ''">
                    <div x-show="amountTouched && amountError" class="text-danger small mt-1" x-text="amountError"></div>
                    <x-input-error :messages="$errors->get('amount')" />
                </div>
                <div class="col-md-6">
                    <label for="paid_on" class="form-label">Paid on <span class="text-danger">*</span></label>
                    <input id="paid_on" name="paid_on" type="date" value="{{ old('paid_on', now()->format('Y-m-d')) }}" required
                           x-model="paidOn" @input="paidOnTouched = true" class="form-control"
                           :class="(paidOnTouched && paidOnError) || {{ $errors->has('paid_on') ? 'true' : 'false' }} ? 'is-invalid' : ''">
                    <div x-show="paidOnTouched && paidOnError" class="text-danger small mt-1" x-text="paidOnError"></div>
                    <x-input-error :messages="$errors->get('paid_on')" />
                </div>
                <div class="col-md-6">
                    <label for="method" class="form-label">Method</label>
                    <input id="method" name="method" type="text" value="{{ old('method') }}"
                           class="form-control @error('method') is-invalid @enderror" placeholder="e.g. bank transfer, PayPal">
                    <x-input-error :messages="$errors->get('method')" />
                </div>
                <div class="col-12">
                    <label for="notes" class="form-label">Notes</label>
                    <textarea id="notes" name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
                    <x-input-error :messages="$errors->get('notes')" />
                </div>
            </div>
        </form>
        <x-slot name="footer">
            <button type="button" class="btn btn-light" @click="$dispatch('close-modal', 'createPayment')">Cancel</button>
            <button type="submit" form="create-payment-form" class="btn btn-primary"><i class="icofont-save me-1"></i> Save Payment</button>
        </x-slot>
    </x-modal>
</x-app-layout>
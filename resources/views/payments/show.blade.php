<x-app-layout>
    @section('title', 'Payment')

    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <h4 class="mb-0 fw-semibold">Payment</h4>
            <button type="button" class="btn btn-primary" onclick="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'editPayment'}))">
                <i class="icofont-edit me-1"></i> Edit
            </button>
        </div>
    </x-slot>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row g-4 text-center text-md-start">
                        <div class="col-6 col-md-3">
                            <p class="text-muted mb-1 fs-13">Invoice</p>
                            <p class="fw-medium mb-0"><a href="{{ route('invoices.show', $payment->invoice) }}" class="text-body">{{ $payment->invoice->number }}</a></p>
                        </div>
                        <div class="col-6 col-md-3">
                            <p class="text-muted mb-1 fs-13">Client</p>
                            <p class="fw-medium mb-0"><a href="{{ route('clients.show', $payment->invoice->client) }}" class="text-body">{{ $payment->invoice->client->name }}</a></p>
                        </div>
                        <div class="col-6 col-md-3">
                            <p class="text-muted mb-1 fs-13">Paid on</p>
                            <p class="fw-medium mb-0">{{ $payment->paid_on->format('Y-m-d') }}</p>
                        </div>
                        <div class="col-6 col-md-3">
                            <p class="text-muted mb-1 fs-13">Method</p>
                            <p class="fw-medium mb-0">{{ $payment->method ?? '—' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card text-center">
                <div class="card-body">
                    <p class="text-muted mb-1 fs-13">Amount</p>
                    <h3 class="fw-bold text-success mb-0">{{ number_format($payment->amount, 2) }}</h3>
                </div>
            </div>
        </div>
    </div>

    @if ($payment->notes)
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <p class="mb-0 text-muted">{{ $payment->notes }}</p>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <x-modal name="editPayment" title="Edit Payment" size="lg" :open="(bool) $errors->any()" :dismissible="true">
        <form id="edit-payment-form" method="POST" action="{{ route('payments.update', $payment) }}" x-data="{
            amount: @js((string) old('amount', $payment->amount)), paidOn: @js((string) old('paid_on', $payment->paid_on->format('Y-m-d'))), amountTouched: false, paidOnTouched: false,
            get amountError() { if (this.amount === '') return 'Amount is required.'; const n = Number(this.amount); if (Number.isNaN(n)) return 'Amount must be a number.'; if (n <= 0) return 'Amount must be greater than 0.'; return ''; },
            get paidOnError() { if (!this.paidOn) return 'Payment date is required.'; const today = new Date().toISOString().slice(0,10); if (this.paidOn > today) return 'Payment date cannot be in the future.'; return ''; },
        }">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="invoice_id" class="form-label">Invoice <span class="text-danger">*</span></label>
                    <select id="invoice_id" name="invoice_id" required class="form-select @error('invoice_id') is-invalid @enderror">
                        @foreach ($invoices as $invoice)
                            <option value="{{ $invoice->id }}" @selected(old('invoice_id', $payment->invoice_id) == $invoice->id)>
                                {{ $invoice->number }} — {{ $invoice->client->name }} ({{ number_format($invoice->amount, 2) }})
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('invoice_id')" />
                </div>
                <div class="col-md-6">
                    <label for="amount" class="form-label">Amount <span class="text-danger">*</span></label>
                    <input id="amount" name="amount" type="number" step="0.01" min="0.01" value="{{ old('amount', $payment->amount) }}" required
                           x-model="amount" @input="amountTouched = true" class="form-control"
                           :class="(amountTouched && amountError) || {{ $errors->has('amount') ? 'true' : 'false' }} ? 'is-invalid' : ''">
                    <div x-show="amountTouched && amountError" class="text-danger small mt-1" x-text="amountError"></div>
                    <x-input-error :messages="$errors->get('amount')" />
                </div>
                <div class="col-md-6">
                    <label for="paid_on" class="form-label">Paid on <span class="text-danger">*</span></label>
                    <input id="paid_on" name="paid_on" type="date" value="{{ old('paid_on', $payment->paid_on->format('Y-m-d')) }}" required
                           x-model="paidOn" @input="paidOnTouched = true" class="form-control"
                           :class="(paidOnTouched && paidOnError) || {{ $errors->has('paid_on') ? 'true' : 'false' }} ? 'is-invalid' : ''">
                    <div x-show="paidOnTouched && paidOnError" class="text-danger small mt-1" x-text="paidOnError"></div>
                    <x-input-error :messages="$errors->get('paid_on')" />
                </div>
                <div class="col-md-6">
                    <label for="method" class="form-label">Method</label>
                    <input id="method" name="method" type="text" value="{{ old('method', $payment->method) }}" class="form-control @error('method') is-invalid @enderror">
                    <x-input-error :messages="$errors->get('method')" />
                </div>
                <div class="col-12">
                    <label for="notes" class="form-label">Notes</label>
                    <textarea id="notes" name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $payment->notes) }}</textarea>
                    <x-input-error :messages="$errors->get('notes')" />
                </div>
            </div>
        </form>
        <x-slot name="footer">
            <form id="delete-payment-form" method="POST" action="{{ route('payments.destroy', $payment) }}" class="me-auto d-inline">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-outline-danger"><i class="icofont-trash me-1"></i> Delete</button>
            </form>
            <button type="button" class="btn btn-light" @click="$dispatch('close-modal', 'editPayment')">Cancel</button>
            <button type="submit" form="edit-payment-form" class="btn btn-primary"><i class="icofont-save me-1"></i> Update Payment</button>
        </x-slot>
    </x-modal>
</x-app-layout>
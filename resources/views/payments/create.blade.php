<x-app-layout>
    @section('title', 'Record Payment')

    <x-slot name="header">
        <h4 class="mb-0 fw-semibold">Record Payment</h4>
    </x-slot>

    <div class="container">
        <x-modal name="createPayment" title="Record Payment" size="lg" :open="true" :dismissible="false">
            <form
                id="create-payment-form"
                method="POST"
                action="{{ route('payments.store') }}"
                x-data="{
                    amount: @js((string) old('amount', '')),
                    paidOn: @js((string) old('paid_on', now()->format('Y-m-d'))),
                    amountTouched: false,
                    paidOnTouched: false,
                    get amountError() {
                        if (this.amount === '') return 'Amount is required.';
                        const n = Number(this.amount);
                        if (Number.isNaN(n)) return 'Amount must be a number.';
                        if (n <= 0) return 'Amount must be greater than 0.';
                        return '';
                    },
                    get paidOnError() {
                        if (! this.paidOn) return 'Payment date is required.';
                        const today = new Date().toISOString().slice(0, 10);
                        if (this.paidOn > today) return 'Payment date cannot be in the future.';
                        return '';
                    },
                }"
            >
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
                               x-model="amount"
                               @input="amountTouched = true"
                               @blur="amountTouched = true"
                               class="form-control"
                               :class="(amountTouched && amountError) || {{ $errors->has('amount') ? 'true' : 'false' }} ? 'is-invalid' : ''">
                        <div x-show="amountTouched && amountError" class="text-danger small mt-1" x-text="amountError"></div>
                        <x-input-error :messages="$errors->get('amount')" />
                    </div>
                    <div class="col-md-6">
                        <label for="paid_on" class="form-label">Paid on <span class="text-danger">*</span></label>
                        <input id="paid_on" name="paid_on" type="date" value="{{ old('paid_on', now()->format('Y-m-d')) }}" required
                               x-model="paidOn"
                               @input="paidOnTouched = true"
                               @blur="paidOnTouched = true"
                               class="form-control"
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
                <a href="{{ route('payments.index') }}" class="btn btn-light">Cancel</a>
                <button type="submit" form="create-payment-form" class="btn btn-primary"><i class="icofont-save me-1"></i> Save Payment</button>
            </x-slot>
        </x-modal>
    </div>
</x-app-layout>
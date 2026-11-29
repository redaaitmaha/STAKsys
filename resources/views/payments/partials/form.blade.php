{{-- Payment fields shared by payments/create, payments/edit, the index
     create-modal and the show edit-modal. Expects: ?Payment $payment,
     $invoices. The Alpine validation contract (amount, paidOn + touched
     flags, amountError/paidOnError getters) is identical everywhere. --}}
@php
    $payment ??= null;
    $invoices ??= collect();

    $invoiceOptions = $invoices->map(fn ($invoice) => [
        'value' => (string) $invoice->id,
        'label' => $invoice->number,
        'meta' => trim(($invoice->client?->name ?? '').' — '.number_format((float) $invoice->amount, 2)),
    ])->all();

    $selectedInvoice = old('invoice_id', $payment->invoice_id ?? (request('invoice_id') ?? ($invoices->firstWhere('number', request('invoice'))?->id ?? null)));
    $paidOn = old('paid_on', $payment->paid_on?->format('Y-m-d') ?? now()->format('Y-m-d'));
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label for="invoice_id" class="form-label">Invoice</label>
        <x-ui.combobox
            name="invoice_id"
            :options="$invoiceOptions"
            :selected="$selectedInvoice"
            placeholder="Select an invoice"
            required
        />
        <x-input-error :messages="$errors->get('invoice_id')" />
    </div>
    <div class="col-md-6">
        <label for="amount" class="form-label">Amount</label>
        {{-- Alpine bindings sit on this plain div: on a component tag, a
             `:` attribute would be evaluated as PHP by Blade, and component
             tags do not forward listeners. Events bubble, so a wrapper
             listener catches them fine. --}}
        <div class="@error('amount') is-invalid @enderror" :class="amountTouched && amountError ? 'is-invalid' : ''">
            <x-ui.currency-input
                name="amount"
                :value="old('amount', $payment->amount ?? '')"
                placeholder="0.00"
            />
        </div>
        <div x-show="amountTouched && amountError" class="text-danger small mt-1" x-text="amountError"></div>
        <x-input-error :messages="$errors->get('amount')" />
    </div>
    <div class="col-md-6">
        <label for="paid_on" class="form-label">Paid on</label>
        <div class="@error('paid_on') is-invalid @enderror" :class="paidOnTouched && paidOnError ? 'is-invalid' : ''">
            <x-ui.date-picker
                name="paid_on"
                :value="$paidOn"
                placeholder="Select date"
                max="{{ now()->toDateString() }}"
            />
        </div>
        <div x-show="paidOnTouched && paidOnError" class="text-danger small mt-1" x-text="paidOnError"></div>
        <x-input-error :messages="$errors->get('paid_on')" />
    </div>
    <div class="col-md-6">
        <label for="method" class="form-label">Method (optional)</label>
        <input id="method" name="method" type="text" value="{{ old('method', $payment->method ?? '') }}"
               class="form-control @error('method') is-invalid @enderror" placeholder="e.g. bank transfer, PayPal">
        <x-input-error :messages="$errors->get('method')" />
    </div>
    <div class="col-12">
        <label for="notes" class="form-label">Notes (optional)</label>
        <textarea id="notes" name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $payment->notes ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('notes')" />
    </div>
</div>

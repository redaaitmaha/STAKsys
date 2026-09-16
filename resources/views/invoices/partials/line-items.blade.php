{{-- Line-items editor + tax/terms/currency panel shared by invoice create/edit forms.
     Expects: ?Invoice $invoice (null on create) --}}
@php
    $existingItems = ($invoice ?? null)?->items ?? collect();
    $initialRows = old('items', $existingItems->map(fn ($i) => [
        'description' => $i->description,
        'quantity' => (string) $i->quantity,
        'unit_price' => (string) $i->unit_price,
    ])->all()) ?: [['description' => old('description', $invoice->description ?? ''), 'quantity' => '1', 'unit_price' => old('amount', $invoice->amount ?? '')]];
    $taxRate = old('tax_rate', (string) ($invoice->tax_rate ?? 0));
    $taxExempt = (bool) old('tax_exempt', (bool) ($invoice->tax_exempt ?? false));
    $paymentTerms = old('payment_terms', $invoice->payment_terms ?? '');
    $currencyCode = old('currency', $invoice->currency_code ?? 'MAD');
@endphp
<div class="col-12">
    <label class="form-label fw-semibold">Line items</label>
    <div class="border rounded-3 p-3 bg-light-subtle">
        <div class="row g-2 align-items-end" x-data="{
            rows: @js($initialRows),
            add() { this.rows.push({ description: '', quantity: '1', unit_price: '' }) },
            remove(index) { if (this.rows.length > 1) this.rows.splice(index, 1) }
        }">
            <template x-for="(row, index) in rows" :key="index">
                <div class="col-12">
                    <div class="row g-2 align-items-center">
                        <div class="col-12 col-md-6">
                            <input type="text" :name="`items[${index}][description]`" x-model="row.description"
                                   class="form-control form-control-sm" placeholder="e.g. Logo design — 3 concepts" maxlength="255">
                        </div>
                        <div class="col-6 col-md-2">
                            <input type="number" :name="`items[${index}][quantity]`" x-model="row.quantity"
                                   class="form-control form-control-sm" step="0.01" min="0.01" placeholder="Qty">
                        </div>
                        <div class="col-6 col-md-3">
                            <input type="number" :name="`items[${index}][unit_price]`" x-model="row.unit_price"
                                   class="form-control form-control-sm" step="0.01" min="0" placeholder="Unit price">
                        </div>
                        <div class="col-12 col-md-1 text-end">
                            <button type="button" class="btn btn-sm btn-outline-danger" @click="remove(index)"
                                    x-show="rows.length > 1" title="Remove line">
                                <i class="icofont-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </template>
            <div class="col-12 mt-2">
                <button type="button" class="btn btn-sm btn-outline-primary" @click="add()">
                    <i class="icofont-plus me-1"></i> Add line
                </button>
                <span class="form-text text-muted ms-2">Amount is auto-calculated from lines + tax when saved.</span>
            </div>
        </div>
    </div>
</div>

<div class="col-md-3">
    <label for="tax_rate" class="form-label">Tax rate %</label>
    <input id="tax_rate" name="tax_rate" type="number" step="0.01" min="0" max="100"
           value="{{ $taxRate }}"
           class="form-control @error('tax_rate') is-invalid @enderror" placeholder="e.g. 20">
    <x-input-error :messages="$errors->get('tax_rate')" />
</div>
<div class="col-md-3 d-flex align-items-end">
    <div class="form-check form-switch mb-2">
        <input class="form-check-input" type="checkbox" role="switch" id="tax_exempt" name="tax_exempt" value="1"
               @checked($taxExempt)>
        <label class="form-check-label" for="tax_exempt">Tax exempt / reverse charge</label>
    </div>
</div>
<div class="col-md-3">
    <label for="payment_terms" class="form-label">Payment terms</label>
    <select id="payment_terms" name="payment_terms" class="form-select @error('payment_terms') is-invalid @enderror">
        <option value="">—</option>
        @foreach (['on_receipt' => 'Due on receipt', 'net_7' => 'Net 7', 'net_15' => 'Net 15', 'net_30' => 'Net 30', 'net_60' => 'Net 60'] as $value => $label)
            <option value="{{ $value }}" @selected($paymentTerms === $value)>{{ $label }}</option>
        @endforeach
    </select>
    <div class="form-text text-muted fs-12">Sets the due date when none is given.</div>
    <x-input-error :messages="$errors->get('payment_terms')" />
</div>
<div class="col-md-3">
    <label for="currency" class="form-label">Currency</label>
    <select id="currency" name="currency" class="form-select @error('currency') is-invalid @enderror">
        @foreach (['MAD', 'USD', 'EUR', 'GBP', 'CHF', 'CAD', 'AUD', 'JPY', 'CNY', 'AED', 'SAR', 'TND', 'DZD', 'EGP'] as $code)
            <option value="{{ $code }}" @selected($currencyCode === $code)>{{ $code }}</option>
        @endforeach
    </select>
    <div class="form-text text-muted fs-12">Defaults to your account currency.</div>
    <x-input-error :messages="$errors->get('currency')" />
</div>

{{-- Invoice fields shared by invoices/create, invoices/edit, the index
     create-modal and the show edit-modal. Expects: ?Invoice $invoice,
     $clients. Field names and the Alpine validation contract (amount,
     issueDate, dueDate + *Touched flags, amountError/dueDateError getters)
     are identical on every call site, so all four forms post the same payload.

     Call-site toggles:
       $withDescription  show the PDF description field (create page, show modal)
       $withLineItems    embed the line-items editor (create/edit pages);
                         amount is then computed, so no plain amount field
       $withAmount       show the plain amount field (index modal, show modal) --}}
@php
    $invoice ??= null;
    $clients ??= collect();
    $withDescription ??= false;
    $withLineItems ??= false;
    $withAmount ??= ! $withLineItems;
    $withNotes ??= true;

    $selectedClient = old('client_id', $invoice->client_id ?? $clients->firstWhere('slug', request('client'))?->id);
    $issueDate = old('issue_date', $invoice?->issue_date?->format('Y-m-d') ?? now()->format('Y-m-d'));
    $dueDate = old('due_date', $invoice?->due_date?->format('Y-m-d'));
@endphp

{{-- Primary pair: who the invoice is for, and what it covers. --}}
<div class="row g-3">
    <div class="col-md-6">
        <label for="client_id" class="form-label">Client</label>
        <x-ui.combobox
            name="client_id"
            :options="$clients"
            :selected="$selectedClient"
            placeholder="Select a client"
            required
        />
        <x-input-error :messages="$errors->get('client_id')" />
    </div>

    @if ($withDescription)
        <div class="col-md-6">
            <label for="description" class="form-label">Description (optional) <span class="text-muted fs-12">— shown on the PDF</span></label>
            <input id="description" name="description" type="text" value="{{ old('description', $invoice->description ?? '') }}" maxlength="255"
                   class="form-control @error('description') is-invalid @enderror" placeholder="e.g. Brand identity design — March retainer">
            <x-input-error :messages="$errors->get('description')" />
        </div>
    @endif
</div>

{{-- Secondary details, grouped like the project and task forms so every
     create/edit modal reads the same. --}}
<div class="stak-form-section">
    <p class="stak-form-section__title">Details</p>

    <div class="row g-3">
        {{-- Draft | Sent | Paid are short, so the segmented control stays in a
             half-width column without squeezing. --}}
        <div class="col-md-6">
            <label id="status-label" class="form-label">Status</label>
            <x-ui.pill-select
                name="status"
                :options="['draft' => 'Draft', 'sent' => 'Sent', 'paid' => 'Paid']"
                :selected="old('status', $invoice->status ?? 'draft')"
                aria-label="Invoice status"
            />
            <x-input-error :messages="$errors->get('status')" />
        </div>

        @if ($withAmount)
            {{-- Alpine bindings sit on this plain div: on a component tag, a
                 `:` attribute would be evaluated as PHP by Blade. The class is
                 styled onto the inner control via _field-controls.scss. --}}
            <div class="col-md-6">
                <label for="amount" class="form-label">Amount</label>
                <div class="@error('amount') is-invalid @enderror" :class="amountTouched && amountError ? 'is-invalid' : ''">
                    <x-ui.currency-input
                        name="amount"
                        :value="old('amount', $invoice->amount ?? '')"
                        placeholder="0.00"
                        x-on:currency-changed="amount = $event.detail.value; amountTouched = true"
                        x-on:focusout="amountTouched = true"
                    />
                </div>
                <div x-show="amountTouched && amountError" class="text-danger small mt-1" x-text="amountError"></div>
                <x-input-error :messages="$errors->get('amount')" />
            </div>
        @endif

        <div class="col-md-6">
            <label for="issue_date" class="form-label">Issue date</label>
            <div class="@error('issue_date') is-invalid @enderror">
                <x-ui.date-picker
                    name="issue_date"
                    :value="$issueDate"
                    placeholder="Select date"
                    x-on:date-selected="issueDate = $event.detail.value"
                />
            </div>
            <x-input-error :messages="$errors->get('issue_date')" />
        </div>

        <div class="col-md-6">
            <label for="due_date" class="form-label">Due date (optional)</label>
            <div class="@error('due_date') is-invalid @enderror" :class="dueTouched && dueDateError ? 'is-invalid' : ''">
                <x-ui.date-picker
                    name="due_date"
                    :value="$dueDate"
                    placeholder="Select date"
                    x-on:date-selected="dueDate = $event.detail.value; dueTouched = true"
                />
            </div>
            <div x-show="dueTouched && dueDateError" class="text-danger small mt-1" x-text="dueDateError"></div>
            @if ($withLineItems)
                <div class="form-text text-muted fs-12">Optional — auto-set from payment terms if blank.</div>
            @endif
            <x-input-error :messages="$errors->get('due_date')" />
        </div>
    </div>
</div>

@if ($withLineItems)
    {{-- Amount is computed from the lines + tax on the server; the hidden
         field just carries a fallback, exactly as the pages did before. --}}
    <input type="hidden" name="amount" value="{{ old('amount', (string) ($invoice->amount ?? 0)) }}">

    @include('invoices.partials.line-items', ['invoice' => $invoice])
@endif

@if ($withNotes)
    <div class="row g-3 mt-0">
        <div class="col-12">
            <label for="notes" class="form-label">Notes (optional)</label>
            <textarea id="notes" name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $invoice->notes ?? '') }}</textarea>
            <x-input-error :messages="$errors->get('notes')" />
        </div>
    </div>
@endif

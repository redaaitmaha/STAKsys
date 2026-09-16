<x-app-layout>
    @section('title', 'Create Invoice')

    <x-slot name="header">
        <h4 class="mb-0 fw-semibold">Create Invoice</h4>
    </x-slot>

    <div class="container">
        <x-modal name="createInvoice" title="Create Invoice" size="lg" :open="true" :dismissible="false">
            <form
                id="create-invoice-form"
                method="POST"
                action="{{ route('invoices.store') }}"
                x-data="{
                    amount: @js((string) old('amount', '')),
                    issueDate: @js((string) old('issue_date', now()->format('Y-m-d'))),
                    dueDate: @js((string) old('due_date', '')),
                    amountTouched: false,
                    dueTouched: false,
                    get amountError() {
                        if (this.amount === '') return 'Amount is required.';
                        const n = Number(this.amount);
                        if (Number.isNaN(n)) return 'Amount must be a number.';
                        if (n <= 0) return 'Amount must be greater than 0.';
                        return '';
                    },
                    get dueDateError() {
                        if (! this.dueDate) return '';
                        if (this.issueDate && this.dueDate < this.issueDate) return 'Due date cannot be before the issue date.';
                        return '';
                    },
                }"
            >
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="client_id" class="form-label">Client <span class="text-danger">*</span></label>
                        <select id="client_id" name="client_id" required class="form-select @error('client_id') is-invalid @enderror">
                            <option value="">Select a client</option>
                            @foreach ($clients as $client)
                                <option value="{{ $client->id }}" @selected(old('client_id', request('client_id')) == $client->id)>{{ $client->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('client_id')" />
                    </div>
                    <div class="col-12">
                        <label for="description" class="form-label">Description <span class="text-muted fs-12">(what this invoice is for — shown on the PDF)</span></label>
                        <input id="description" name="description" type="text" value="{{ old('description') }}" maxlength="255"
                               class="form-control @error('description') is-invalid @enderror" placeholder="e.g. Brand identity design — March retainer">
                        <x-input-error :messages="$errors->get('description')" />
                    </div>
                    <div class="col-md-6">
                        <label for="status" class="form-label">Status</label>
                        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                            @foreach (['draft', 'sent', 'paid'] as $status)
                                <option value="{{ $status }}" @selected(old('status', 'draft') === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('status')" />
                    </div>
                    <div class="col-md-6">
                        <label for="issue_date" class="form-label">Issue date <span class="text-danger">*</span></label>
                        <input id="issue_date" name="issue_date" type="date" value="{{ old('issue_date', now()->format('Y-m-d')) }}" required
                               x-model="issueDate"
                               class="form-control"
                               :class="{{ $errors->has('issue_date') ? 'true' : 'false' }} ? 'is-invalid' : ''">
                        <x-input-error :messages="$errors->get('issue_date')" />
                    </div>
                    <div class="col-md-6">
                        <label for="due_date" class="form-label">Due date</label>
                        <input id="due_date" name="due_date" type="date" value="{{ old('due_date') }}"
                               x-model="dueDate"
                               @input="dueTouched = true"
                               @blur="dueTouched = true"
                               class="form-control"
                               :class="(dueTouched && dueDateError) || {{ $errors->has('due_date') ? 'true' : 'false' }} ? 'is-invalid' : ''">
                        <div x-show="dueTouched && dueDateError" class="text-danger small mt-1" x-text="dueDateError"></div>
                        <div class="form-text text-muted fs-12">Optional — auto-set from payment terms if blank.</div>
                        <x-input-error :messages="$errors->get('due_date')" />
                    </div>

                    <input type="hidden" name="amount" value="{{ old('amount', '0') }}">

                    @include('invoices.partials.line-items', ['invoice' => null])

                    <div class="col-12">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea id="notes" name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
                        <x-input-error :messages="$errors->get('notes')" />
                    </div>
                </div>
            </form>

            <x-slot name="footer">
                <a href="{{ route('invoices.index') }}" class="btn btn-light">Cancel</a>
                <button type="submit" form="create-invoice-form" class="btn btn-primary"><i class="icofont-save me-1"></i> Save Invoice</button>
            </x-slot>
        </x-modal>
    </div>
</x-app-layout>
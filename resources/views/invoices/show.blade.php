<x-app-layout>
    @section('title', $invoice->number)

    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <h4 class="mb-0 fw-semibold">{{ $invoice->number }}</h4>
            </div>
            <div class="d-flex gap-2">
                @if (! in_array($invoice->status, ['written_off', 'disputed', 'paid']))
                    <x-modal name="writeOffInvoice" title="Write off invoice" size="sm" variant="danger" triggerLabel="Write off" triggerVariant="outline-danger">
                        <p class="fw-semibold text-danger mb-2">Write off {{ $invoice->number }}?</p>
                        <p class="text-muted mb-0">This marks the invoice as written off. It can only be undone with "Revert to Sent".</p>
                        <form id="write-off-invoice-form" method="POST" action="{{ route('invoices.write-off', $invoice) }}">
                            @csrf
                        </form>
                        <x-slot name="footer">
                            <button type="button" class="btn btn-light" @click="$dispatch('close-modal', 'writeOffInvoice')">Cancel</button>
                            <button type="submit" form="write-off-invoice-form" class="btn btn-danger">Write off</button>
                        </x-slot>
                    </x-modal>
                    <x-modal name="disputeInvoice" title="Dispute invoice" size="sm" variant="danger" triggerLabel="Dispute" triggerVariant="outline-warning">
                        <p class="fw-semibold text-danger mb-2">Dispute {{ $invoice->number }}?</p>
                        <p class="text-muted mb-0">This marks the invoice as disputed. It can only be undone with "Revert to Sent".</p>
                        <form id="dispute-invoice-form" method="POST" action="{{ route('invoices.dispute', $invoice) }}">
                            @csrf
                        </form>
                        <x-slot name="footer">
                            <button type="button" class="btn btn-light" @click="$dispatch('close-modal', 'disputeInvoice')">Cancel</button>
                            <button type="submit" form="dispute-invoice-form" class="btn btn-danger">Dispute</button>
                        </x-slot>
                    </x-modal>
                @endif
                @if (in_array($invoice->status, ['written_off', 'disputed']))
                    <x-modal name="revertInvoice" title="Revert to Sent" size="sm" variant="default" triggerLabel="Revert to Sent" triggerVariant="outline-secondary">
                        <p class="fw-semibold mb-2">Revert {{ $invoice->number }} to sent?</p>
                        <p class="text-muted mb-0">This re-enables automatic status updates based on payments.</p>
                        <form id="revert-invoice-form" method="POST" action="{{ route('invoices.revert-to-sent', $invoice) }}">
                            @csrf
                        </form>
                        <x-slot name="footer">
                            <button type="button" class="btn btn-light" @click="$dispatch('close-modal', 'revertInvoice')">Cancel</button>
                            <button type="submit" form="revert-invoice-form" class="btn btn-primary">Revert</button>
                        </x-slot>
                    </x-modal>
                @endif
                <a href="{{ route('invoices.pdf', $invoice) }}" class="btn btn-outline-danger">
                    <i class="icofont-file-pdf me-1"></i> PDF
                </a>
                @if (! in_array($invoice->status, ['paid', 'written_off', 'disputed']))
                    <a href="{{ route('payments.create', ['invoice_id' => $invoice->id]) }}" class="btn btn-primary">
                        <i class="icofont-money me-1"></i> Record Payment
                    </a>
                @endif
                <button type="button" class="btn btn-outline-secondary" onclick="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'editInvoice'}))">
                    <i class="icofont-edit me-1"></i> Edit
                </button>
            </div>
        </div>
    </x-slot>

    @php $displayStatus = $invoice->displayStatus(); @endphp

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row g-4 text-center text-md-start">
                        <div class="col-6 col-md-3">
                            <p class="text-muted mb-1 fs-13">Client</p>
                            <p class="fw-medium mb-0"><a href="{{ route('clients.show', $invoice->client) }}" class="text-body">{{ $invoice->client->name }}</a></p>
                        </div>
                        <div class="col-6 col-md-3">
                            <p class="text-muted mb-1 fs-13">Status</p>
                            <p class="fw-medium mb-0"><x-status-badge :status="$displayStatus" /></p>
                        </div>
                        <div class="col-6 col-md-3">
                            <p class="text-muted mb-1 fs-13">Issued</p>
                            <p class="fw-medium mb-0">{{ $invoice->issue_date->format('Y-m-d') }}</p>
                        </div>
                        <div class="col-6 col-md-3">
                            <p class="text-muted mb-1 fs-13">Due</p>
                            <p class="fw-medium mb-0">{{ $invoice->due_date?->format('Y-m-d') ?? '—' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <p class="text-muted mb-1 fs-13">Amount</p>
                    <h4 class="fw-bold mb-0">{{ number_format($invoice->amount, 2) }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <p class="text-muted mb-1 fs-13">Paid</p>
                    <h4 class="fw-bold text-success mb-0">{{ number_format($invoice->paidAmount(), 2) }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <p class="text-muted mb-1 fs-13">Balance</p>
                    <h4 class="fw-bold text-danger mb-0">{{ number_format($invoice->balance(), 2) }}</h4>
                </div>
            </div>
        </div>
    </div>

    @if ($invoice->notes)
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <p class="mb-0 text-muted">{{ $invoice->notes }}</p>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title mb-0">Payments</h5>
                    <a href="{{ route('payments.create', ['invoice_id' => $invoice->id]) }}" class="text-primary fs-12">+ Record payment</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Paid on</th>
                                    <th>Method</th>
                                    <th class="text-end">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($invoice->payments as $payment)
                                    <tr>
                                        <td>{{ $payment->paid_on->format('Y-m-d') }}</td>
                                        <td>{{ $payment->method ?? '—' }}</td>
                                        <td class="text-end fw-medium">{{ number_format($payment->amount, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-center text-muted py-4">No payments recorded.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @php $paymentCount = $invoice->payments()->count(); @endphp

    <x-modal name="editInvoice" title="Edit Invoice" size="lg" :open="(bool) $errors->any()" :dismissible="true">
        <form id="edit-invoice-form" method="POST" action="{{ route('invoices.update', $invoice) }}" x-data="{
            amount: @js((string) old('amount', $invoice->amount)), issueDate: @js((string) old('issue_date', $invoice->issue_date->format('Y-m-d'))), dueDate: @js((string) old('due_date', $invoice->due_date?->format('Y-m-d') ?? '')), amountTouched: false, dueTouched: false,
            get amountError() { if (this.amount === '') return 'Amount is required.'; const n = Number(this.amount); if (Number.isNaN(n)) return 'Amount must be a number.'; if (n <= 0) return 'Amount must be greater than 0.'; return ''; },
            get dueDateError() { if (!this.dueDate) return ''; if (this.issueDate && this.dueDate < this.issueDate) return 'Due date cannot be before the issue date.'; return ''; },
        }">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="client_id" class="form-label">Client <span class="text-danger">*</span></label>
                    <select id="client_id" name="client_id" required class="form-select @error('client_id') is-invalid @enderror">
                        @foreach ($clients as $client)
                            <option value="{{ $client->id }}" @selected(old('client_id', $invoice->client_id) == $client->id)>{{ $client->name }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('client_id')" />
                </div>
                <div class="col-md-6">
                    <label for="description" class="form-label">Description <span class="text-muted fs-12">(shown on the PDF)</span></label>
                    <input id="description" name="description" type="text" value="{{ old('description', $invoice->description) }}" maxlength="255"
                           class="form-control @error('description') is-invalid @enderror" placeholder="e.g. Brand identity design — March retainer">
                    <x-input-error :messages="$errors->get('description')" />
                </div>
                <div class="col-md-6">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                        @foreach (['draft', 'sent', 'paid'] as $status)
                            <option value="{{ $status }}" @selected(old('status', $invoice->status) === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('status')" />
                </div>
                <div class="col-md-6">
                    <label for="amount" class="form-label">Amount <span class="text-danger">*</span></label>
                    <input id="amount" name="amount" type="number" step="0.01" min="0" value="{{ old('amount', $invoice->amount) }}" required
                           x-model="amount" @input="amountTouched = true" class="form-control"
                           :class="(amountTouched && amountError) || {{ $errors->has('amount') ? 'true' : 'false' }} ? 'is-invalid' : ''">
                    <div x-show="amountTouched && amountError" class="text-danger small mt-1" x-text="amountError"></div>
                    <x-input-error :messages="$errors->get('amount')" />
                </div>
                <div class="col-md-6">
                    <label for="issue_date" class="form-label">Issue date <span class="text-danger">*</span></label>
                    <input id="issue_date" name="issue_date" type="date" value="{{ old('issue_date', $invoice->issue_date->format('Y-m-d')) }}" required
                           x-model="issueDate" class="form-control"
                           :class="{{ $errors->has('issue_date') ? 'true' : 'false' }} ? 'is-invalid' : ''">
                    <x-input-error :messages="$errors->get('issue_date')" />
                </div>
                <div class="col-md-6">
                    <label for="due_date" class="form-label">Due date</label>
                    <input id="due_date" name="due_date" type="date" value="{{ old('due_date', $invoice->due_date?->format('Y-m-d')) }}"
                           x-model="dueDate" @input="dueTouched = true" class="form-control"
                           :class="(dueTouched && dueDateError) || {{ $errors->has('due_date') ? 'true' : 'false' }} ? 'is-invalid' : ''">
                    <div x-show="dueTouched && dueDateError" class="text-danger small mt-1" x-text="dueDateError"></div>
                    <x-input-error :messages="$errors->get('due_date')" />
                </div>
                <div class="col-12">
                    <label for="notes" class="form-label">Notes</label>
                    <textarea id="notes" name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $invoice->notes) }}</textarea>
                    <x-input-error :messages="$errors->get('notes')" />
                </div>
            </div>
        </form>
        <x-slot name="footer">
            <button type="button" class="btn btn-outline-danger me-auto" onclick="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'deleteInvoice'}))"><i class="icofont-trash me-1"></i> Delete</button>
            <button type="button" class="btn btn-light" @click="$dispatch('close-modal', 'editInvoice')">Cancel</button>
            <button type="submit" form="edit-invoice-form" class="btn btn-primary"><i class="icofont-save me-1"></i> Update Invoice</button>
        </x-slot>
    </x-modal>

    <x-modal name="deleteInvoice" title="Delete Invoice" size="sm" variant="danger">
        <p class="fw-semibold text-danger mb-2">Delete {{ $invoice->number }}?</p>
        <p class="text-muted mb-0">This action cannot be undone. Deleting this invoice will also delete {{ $paymentCount }} payment{{ $paymentCount !== 1 ? 's' : '' }}. The client record is not affected.</p>
        <form id="delete-invoice-form" method="POST" action="{{ route('invoices.destroy', $invoice) }}">
            @csrf @method('DELETE')
        </form>
        <x-slot name="footer">
            <button type="button" class="btn btn-light" @click="$dispatch('close-modal', 'deleteInvoice')">Cancel</button>
            <button type="submit" form="delete-invoice-form" class="btn btn-danger"><i class="icofont-trash me-1"></i> Delete Invoice</button>
        </x-slot>
    </x-modal>
</x-app-layout>
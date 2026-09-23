<x-app-layout>
    @section('title', $invoice->number)

    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <x-ui.breadcrumbs :items="[
                    ['label' => 'Invoices', 'url' => route('invoices.index')],
                    ['label' => $invoice->number, 'url' => null],
                ]" />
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
                            <x-ui.submit-button form="write-off-invoice-form" variant="danger" label="Write off" saving-label="Working…" />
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
                            <x-ui.submit-button form="dispute-invoice-form" variant="danger" label="Dispute" saving-label="Working…" />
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
                            <x-ui.submit-button form="revert-invoice-form" label="Revert" saving-label="Reverting…" />
                        </x-slot>
                    </x-modal>
                @endif
                <a href="{{ route('invoices.pdf', $invoice) }}" class="btn btn-outline-danger">
                    <i class="icofont-file-pdf me-1"></i> PDF
                </a>
                @if (! in_array($invoice->status, ['paid', 'written_off', 'disputed']))
                    <a href="{{ route('payments.create', ['invoice' => $invoice]) }}" class="btn btn-primary">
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
                    <a href="{{ route('payments.create', ['invoice' => $invoice]) }}" class="text-primary fs-12">+ Record payment</a>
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
                                    <tr><td colspan="3"><x-empty-state title="No payments recorded" message="Payments appear here as they come in." icon="icofont-credit-card" compact /></td></tr>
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
            @include('invoices.partials.form', ['withDescription' => true])
        </form>
        <x-slot name="footer">
            <button type="button" class="btn btn-outline-danger me-auto" onclick="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'deleteInvoice'}))"><i class="icofont-trash me-1"></i> Delete</button>
            <button type="button" class="btn btn-light" @click="$dispatch('close-modal', 'editInvoice')">Cancel</button>
            <x-ui.submit-button form="edit-invoice-form" label="Update Invoice" />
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
            <x-ui.submit-button form="delete-invoice-form" variant="danger" icon="trash" label="Delete Invoice" saving-label="Deleting…" />
        </x-slot>
    </x-modal>
</x-app-layout>
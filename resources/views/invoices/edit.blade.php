<x-app-layout>
    @section('title', 'Edit Invoice — {{ $invoice->number }}')

    <x-slot name="header">
        <h4 class="mb-0 fw-semibold">Edit Invoice — {{ $invoice->number }}</h4>
    </x-slot>

    <div class="container">
        @php
            $paymentCount = $invoice->payments()->count();
        @endphp

        <x-modal name="editInvoice" title="Edit Invoice" size="lg" :open="true" :dismissible="false">
            <form
                id="edit-invoice-form"
                method="POST"
                action="{{ route('invoices.update', $invoice) }}"
                x-data="{
                    amount: @js((string) old('amount', $invoice->amount)),
                    issueDate: @js((string) old('issue_date', $invoice->issue_date->format('Y-m-d'))),
                    dueDate: @js((string) old('due_date', $invoice->due_date?->format('Y-m-d') ?? '')),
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
                @method('PUT')

                @include('invoices.partials.form', ['withLineItems' => true])
            </form>

            <x-slot name="footer">
                <button type="button" class="btn btn-outline-danger me-auto" onclick="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'deleteInvoice'}))">
                    <i class="icofont-trash me-1"></i> Delete
                </button>
                <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-light">Cancel</a>
                <x-ui.submit-button form="edit-invoice-form" label="Update Invoice" />
            </x-slot>
        </x-modal>

        <x-modal name="deleteInvoice" title="Delete Invoice" size="sm" variant="danger">
            <p class="fw-semibold text-danger mb-2">Delete {{ $invoice->number }}?</p>
            <p class="text-muted mb-0">
                This action cannot be undone. Deleting this invoice will also delete
                {{ $paymentCount }} payment{{ $paymentCount !== 1 ? 's' : '' }}. The client record is not affected.
            </p>

            <form id="delete-invoice-form" method="POST" action="{{ route('invoices.destroy', $invoice) }}">
                @csrf
                @method('DELETE')
            </form>

            <x-slot name="footer">
                <button type="button" class="btn btn-light" @click="$dispatch('close-modal', 'deleteInvoice')">Cancel</button>
                <x-ui.submit-button form="delete-invoice-form" variant="danger" icon="trash" label="Delete Invoice" saving-label="Deleting…" />
            </x-slot>
        </x-modal>
    </div>
</x-app-layout>

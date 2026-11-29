<x-app-layout>
    @section('title', 'Edit Invoice — ' . $invoice->number)

    @php $paymentCount = $invoice->payments()->count(); @endphp

    <x-slot name="header">
        <x-ui.page-header :title="'Edit Invoice — ' . $invoice->number">
            <x-slot name="breadcrumbs">
                <x-ui.breadcrumbs :items="[
                    ['label' => 'Invoices', 'url' => route('invoices.index')],
                    ['label' => $invoice->number, 'url' => route('invoices.show', $invoice)],
                    ['label' => 'Edit', 'url' => null],
                ]" />
            </x-slot>
            <x-slot name="actions">
                <x-ui.button variant="secondary" :href="route('invoices.show', $invoice)" icon="eye">View invoice</x-ui.button>
            </x-slot>
        </x-ui.page-header>
    </x-slot>

    <div class="container">
        <x-ui.card>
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

                <div class="d-flex justify-content-between align-items-center gap-2 mt-4 pt-3 border-top">
                    <x-ui.button variant="outline-danger" icon="trash" x-on:click="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'deleteInvoice'}))">
                        Delete
                    </x-ui.button>
                    <div class="d-flex gap-2">
                        <x-ui.button variant="secondary" :href="route('invoices.show', $invoice)">Cancel</x-ui.button>
                        <x-ui.submit-button form="edit-invoice-form" label="Update Invoice" />
                    </div>
                </div>
            </form>
        </x-ui.card>
    </div>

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
            <x-ui.button variant="secondary" x-on:click="$dispatch('close-modal', 'deleteInvoice')">Cancel</x-ui.button>
            <x-ui.submit-button form="delete-invoice-form" variant="danger" icon="trash" label="Delete Invoice" saving-label="Deleting…" />
        </x-slot>
    </x-modal>
</x-app-layout>

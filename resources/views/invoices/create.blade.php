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

                @include('invoices.partials.form', ['withLineItems' => true])
            </form>

            <x-slot name="footer">
                <a href="{{ route('invoices.index') }}" class="btn btn-light">Cancel</a>
                <x-ui.submit-button form="create-invoice-form" label="Save Invoice" />
            </x-slot>
        </x-modal>
    </div>
</x-app-layout>

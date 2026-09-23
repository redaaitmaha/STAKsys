<x-app-layout>
    @section('title', 'Edit Payment')

    <x-slot name="header">
        <h4 class="mb-0 fw-semibold">Edit Payment</h4>
    </x-slot>

    <div class="container">
        <x-modal name="editPayment" title="Edit Payment" size="lg" :open="true" :dismissible="false">
            <form
                id="edit-payment-form"
                method="POST"
                action="{{ route('payments.update', $payment) }}"
                x-data="{
                    amount: @js((string) old('amount', $payment->amount)),
                    paidOn: @js((string) old('paid_on', $payment->paid_on->format('Y-m-d'))),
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
                @method('PUT')

                @include('payments.partials.form')
            </form>

            <x-slot name="footer">
                <form id="delete-payment-form" method="POST" action="{{ route('payments.destroy', $payment) }}" class="me-auto d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger">
                        <i class="icofont-trash me-1"></i> Delete
                    </button>
                </form>
                <a href="{{ route('payments.show', $payment) }}" class="btn btn-light">Cancel</a>
                <x-ui.submit-button form="edit-payment-form" label="Update Payment" />
            </x-slot>
        </x-modal>
    </div>
</x-app-layout>

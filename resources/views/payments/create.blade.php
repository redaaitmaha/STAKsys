<x-app-layout>
    @section('title', 'Record Payment')

    <x-slot name="header">
        <h4 class="mb-0 fw-semibold">Record Payment</h4>
    </x-slot>

    <div class="container">
        <x-modal name="createPayment" title="Record Payment" size="lg" :open="true" :dismissible="false">
            <form
                id="create-payment-form"
                method="POST"
                action="{{ route('payments.store') }}"
                x-data="{
                    amount: @js((string) old('amount', '')),
                    paidOn: @js((string) old('paid_on', now()->format('Y-m-d'))),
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

                @include('payments.partials.form')
            </form>

            <x-slot name="footer">
                <a href="{{ route('payments.index') }}" class="btn btn-light">Cancel</a>
                <x-ui.submit-button form="create-payment-form" label="Save Payment" />
            </x-slot>
        </x-modal>
    </div>
</x-app-layout>

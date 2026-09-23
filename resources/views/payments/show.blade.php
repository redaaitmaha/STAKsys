<x-app-layout>
    @section('title', 'Payment')

    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <x-ui.breadcrumbs :items="[
                    ['label' => 'Payments', 'url' => route('payments.index')],
                    ['label' => 'Payment', 'url' => null],
                ]" />
                <h4 class="mb-0 fw-semibold">Payment</h4>
            </div>
            <button type="button" class="btn btn-primary" onclick="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'editPayment'}))">
                <i class="icofont-edit me-1"></i> Edit
            </button>
        </div>
    </x-slot>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row g-4 text-center text-md-start">
                        <div class="col-6 col-md-3">
                            <p class="text-muted mb-1 fs-13">Invoice</p>
                            <p class="fw-medium mb-0"><a href="{{ route('invoices.show', $payment->invoice) }}" class="text-body">{{ $payment->invoice->number }}</a></p>
                        </div>
                        <div class="col-6 col-md-3">
                            <p class="text-muted mb-1 fs-13">Client</p>
                            <p class="fw-medium mb-0"><a href="{{ route('clients.show', $payment->invoice->client) }}" class="text-body">{{ $payment->invoice->client->name }}</a></p>
                        </div>
                        <div class="col-6 col-md-3">
                            <p class="text-muted mb-1 fs-13">Paid on</p>
                            <p class="fw-medium mb-0">{{ $payment->paid_on->format('Y-m-d') }}</p>
                        </div>
                        <div class="col-6 col-md-3">
                            <p class="text-muted mb-1 fs-13">Method</p>
                            <p class="fw-medium mb-0">{{ $payment->method ?? '—' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card text-center">
                <div class="card-body">
                    <p class="text-muted mb-1 fs-13">Amount</p>
                    <h3 class="fw-bold text-success mb-0">{{ number_format($payment->amount, 2) }}</h3>
                </div>
            </div>
        </div>
    </div>

    @if ($payment->notes)
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <p class="mb-0 text-muted">{{ $payment->notes }}</p>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <x-modal name="editPayment" title="Edit Payment" size="lg" :open="(bool) $errors->any()" :dismissible="true">
        <form id="edit-payment-form" method="POST" action="{{ route('payments.update', $payment) }}" x-data="{
            amount: @js((string) old('amount', $payment->amount)), paidOn: @js((string) old('paid_on', $payment->paid_on->format('Y-m-d'))), amountTouched: false, paidOnTouched: false,
            get amountError() { if (this.amount === '') return 'Amount is required.'; const n = Number(this.amount); if (Number.isNaN(n)) return 'Amount must be a number.'; if (n <= 0) return 'Amount must be greater than 0.'; return ''; },
            get paidOnError() { if (!this.paidOn) return 'Payment date is required.'; const today = new Date().toISOString().slice(0,10); if (this.paidOn > today) return 'Payment date cannot be in the future.'; return ''; },
        }">
            @csrf @method('PUT')
            @include('payments.partials.form')
        </form>
        <x-slot name="footer">
            <form id="delete-payment-form" method="POST" action="{{ route('payments.destroy', $payment) }}" class="me-auto d-inline">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-outline-danger"><i class="icofont-trash me-1"></i> Delete</button>
            </form>
            <button type="button" class="btn btn-light" @click="$dispatch('close-modal', 'editPayment')">Cancel</button>
            <x-ui.submit-button form="edit-payment-form" label="Update Payment" />
        </x-slot>
    </x-modal>
</x-app-layout>
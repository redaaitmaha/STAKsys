@extends('portal.layouts.app')

@section('title', 'Payment received')

@section('content')
    @php
        $currency = $invoice->currency_code;
        $settled = $invoice->balance() <= 0;
    @endphp

    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="icofont-check-circled display-4 {{ $settled ? 'text-success' : 'text-warning' }} d-block mb-3"></i>

                    <h4 class="fw-semibold mb-2">
                        {{ $settled ? 'Thank you — payment received' : 'Payment is being processed' }}
                    </h4>

                    <p class="text-muted mb-4">
                        Invoice <strong>{{ $invoice->number }}</strong>
                        @if ($settled)
                            is now settled in full.
                        @else
                            still shows a balance of {{ $currency }} {{ number_format($invoice->balance(), 2) }}.
                            If you have just paid, it will clear in a minute.
                        @endif
                    </p>

                    <div class="d-flex justify-content-center gap-2">
                        <a href="{{ route('portal.invoices.show', $invoice) }}" class="btn btn-light">
                            View invoice
                        </a>
                        <a href="{{ route('portal.dashboard') }}" class="btn btn-primary">
                            Back to dashboard
                        </a>
                    </div>
                </div>
            </div>

            <p class="text-muted text-center fs-12 mt-3">
                A confirmation has been emailed to {{ $client->email }}.
            </p>
        </div>
    </div>
@endsection

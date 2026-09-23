<x-guest-layout>
    @section('title', 'Server error')

    <div class="text-center py-5">
        <h1 class="display-1 fw-bold text-primary mb-0">500</h1>
        <h4 class="fw-semibold mb-2">Something went wrong</h4>
        <p class="text-muted mb-4">An unexpected error occurred on our side. It has been logged — please try again.</p>
        <div class="d-flex gap-2 justify-content-center">
            <a href="{{ url()->previous() ?: route('dashboard') }}" class="btn btn-light border">Go back</a>
            <a href="{{ route('dashboard') }}" class="btn btn-primary">
                <i class="icofont-refresh me-1" aria-hidden="true"></i> Try again
            </a>
        </div>
    </div>
</x-guest-layout>

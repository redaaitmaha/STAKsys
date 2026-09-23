<x-guest-layout>
    @section('title', 'Forbidden')

    <div class="text-center py-5">
        <h1 class="display-1 fw-bold text-primary mb-0">403</h1>
        <h4 class="fw-semibold mb-2">You don't have access to this</h4>
        <p class="text-muted mb-4">Your account doesn't have permission to view this page. If you think this is a mistake, ask an administrator.</p>
        <div class="d-flex gap-2 justify-content-center">
            <a href="{{ url()->previous() ?: route('dashboard') }}" class="btn btn-light border">Go back</a>
            <a href="{{ route('dashboard') }}" class="btn btn-primary">
                <i class="icofont-dashboard me-1" aria-hidden="true"></i> Dashboard
            </a>
        </div>
    </div>
</x-guest-layout>

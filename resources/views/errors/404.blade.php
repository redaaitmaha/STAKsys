<x-guest-layout>
    @section('title', 'Page not found')

    <div class="text-center py-5">
        <h1 class="display-1 fw-bold text-primary mb-0">404</h1>
        <h4 class="fw-semibold mb-2">We couldn't find that page</h4>
        <p class="text-muted mb-4">The page may have been moved, renamed, or never existed.</p>
        <div class="d-flex gap-2 justify-content-center">
            <a href="{{ url()->previous() ?: route('dashboard') }}" class="btn btn-light border">Go back</a>
            <a href="{{ route('dashboard') }}" class="btn btn-primary">
                <i class="icofont-dashboard me-1" aria-hidden="true"></i> Dashboard
            </a>
        </div>
    </div>
</x-guest-layout>

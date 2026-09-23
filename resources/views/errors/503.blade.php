<x-guest-layout>
    @section('title', 'Server error')

    <div class="text-center py-5">
        <h1 class="display-1 fw-bold text-primary mb-0">503</h1>
        <h4 class="fw-semibold mb-2">We'll be right back</h4>
        <p class="text-muted mb-4">The application is down for maintenance. Please check back shortly.</p>
        <a href="{{ url()->previous() ?: route('dashboard') }}" class="btn btn-primary">
            <i class="icofont-refresh me-1" aria-hidden="true"></i> Retry
        </a>
    </div>
</x-guest-layout>

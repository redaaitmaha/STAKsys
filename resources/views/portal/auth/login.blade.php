<x-guest-layout>
    @section('title', 'Client Login')

    <div class="col-lg-4 col-md-6 col-12">
        <div class="card card-body mx-auto">
            <div class="text-center mb-4">
                <x-stak-logo variant="full_color_dark_wordmark" height="40" />
                <h4 class="mt-3 fw-semibold">Client Portal</h4>                    <p class="text-muted mb-0">Sign in to view your invoices and messages.</p>

                    @if (session('status'))
                        <div class="alert alert-success mt-3 mb-0">{{ session('status') }}</div>
                    @endif
            </div>

            <form method="POST" action="{{ route('portal.login.store') }}" class="needs-validation" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="form-control @error('email') is-invalid @enderror" placeholder="you@example.com">
                    @error('email')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <input id="password" type="password" name="password" required
                           class="form-control @error('password') is-invalid @enderror" placeholder="••••••••">
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">Sign In</button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>

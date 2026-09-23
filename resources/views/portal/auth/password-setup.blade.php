<x-guest-layout>
    @section('title', 'Set Your Password')

    <div class="col-lg-4 col-md-6 col-12">
        <div class="card card-body mx-auto">
            <div class="text-center mb-4">
                <x-stak-logo variant="full_color_dark_wordmark" height="40" />
                <h4 class="mt-3 fw-semibold">Set Your Password</h4>
                <p class="text-muted mb-0">Create a password to access your client portal.</p>
            </div>

            @if ($invitationInvalid)
                <div class="alert alert-warning">
                    This invitation link is no longer valid. Ask your agency to send a new one,
                    or <a href="{{ route('portal.login') }}" class="alert-link">sign in</a> if you already set a password.
                </div>
            @endif

            <form method="POST" action="{{ route('portal.password.set') }}" class="needs-validation" novalidate>
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input id="password" type="password" name="password" required
                           class="form-control @error('password') is-invalid @enderror" placeholder="••••••••">
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                           class="form-control" placeholder="••••••••">
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">Set Password & Sign In</button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>

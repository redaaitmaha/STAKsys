<x-guest-layout>
    <div class="col-lg-4 mx-auto">
        <div class="card">
            <div class="card-body p-0 bg-black auth-header-box rounded-top">
                <div class="text-center p-3">
                    <a href="/" class="logo logo-admin">
                        <x-stak-logo variant="full_mono_white" height="50" alt="STAK" class="auth-logo" />
                    </a>
                    <h4 class="mt-3 mb-1 fw-semibold text-white fs-18">Forgot Password</h4>
                    <p class="text-muted fw-medium mb-0">Forgot your password? No problem.</p>
                </div>
            </div>
            <div class="card-body pt-0">
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('password.email') }}" class="my-4">
                    @csrf

                    <div class="form-group mb-2">
                        <label for="email" class="form-label">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                               class="form-control @error('email') is-invalid @enderror" placeholder="Enter your email" />
                        <x-input-error :messages="$errors->get('email')" class="mt-1" />
                    </div>

                    <div class="form-group mb-0 row">
                        <div class="col-12">
                            <div class="d-grid mt-3">
                                <button class="btn btn-primary" type="submit">Email Password Reset Link <i class="icofont-paper-plane ms-1"></i></button>
                            </div>
                        </div>
                    </div>
                </form>

                <div class="text-center">
                    <p class="text-muted">
                        Remembered your password ?
                        <a href="{{ route('login') }}" class="text-primary ms-2">Log in</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
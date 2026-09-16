<x-guest-layout>
    <div class="col-lg-4 mx-auto">
        <div class="card">
            <div class="card-body p-0 bg-black auth-header-box rounded-top">
                <div class="text-center p-3">
                    <a href="/" class="logo logo-admin">
                        <x-stak-logo variant="full_mono_white" height="50" alt="STAK" class="auth-logo" />
                    </a>
                    <h4 class="mt-3 mb-1 fw-semibold text-white fs-18">Reset Password</h4>
                    <p class="text-muted fw-medium mb-0">Choose a new password for your account.</p>
                </div>
            </div>
            <div class="card-body pt-0">
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('password.store') }}" class="my-4">
                    @csrf
                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                    <div class="form-group mb-2">
                        <label for="email" class="form-label">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username"
                               class="form-control @error('email') is-invalid @enderror" placeholder="Enter your email" />
                        <x-input-error :messages="$errors->get('email')" class="mt-1" />
                    </div>

                    <div class="form-group mb-2">
                        <label for="password" class="form-label">Password</label>
                        <input id="password" type="password" name="password" required autocomplete="new-password"
                               class="form-control @error('password') is-invalid @enderror" placeholder="Enter your password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-1" />
                    </div>

                    <div class="form-group mb-2">
                        <label for="password_confirmation" class="form-label">Confirm Password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                               class="form-control @error('password_confirmation') is-invalid @enderror" placeholder="Re-enter your password" />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
                    </div>

                    <div class="form-group mb-0 row">
                        <div class="col-12">
                            <div class="d-grid mt-3">
                                <button class="btn btn-primary" type="submit">Reset Password <i class="icofont-refresh ms-1"></i></button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
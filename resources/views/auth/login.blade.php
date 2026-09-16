<x-guest-layout>
    <div class="col-lg-4 mx-auto">
        <div class="card">
            <div class="card-body p-0 bg-black auth-header-box rounded-top">
                <div class="text-center p-3">
                    <a href="/" class="logo logo-admin">
                        <x-stak-logo variant="full_mono_white" height="50" alt="STAK" class="auth-logo" />
                    </a>
                    <h4 class="mt-3 mb-1 fw-semibold text-white fs-18">Let&apos;s Get Started STAK</h4>
                    <p class="text-muted fw-medium mb-0">Sign in to continue to STAK.</p>
                </div>
            </div>
            <div class="card-body pt-0">
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="my-4">
                    @csrf

                    <div class="form-group mb-2">
                        <label for="email" class="form-label">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                               class="form-control @error('email') is-invalid @enderror" placeholder="Enter your email" />
                        <x-input-error :messages="$errors->get('email')" class="mt-1" />
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                               class="form-control @error('password') is-invalid @enderror" placeholder="Enter your password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-1" />
                    </div>

                    <div class="form-group row mt-3">
                        <div class="col-sm-6">
                            <div class="form-check form-switch form-switch-primary">
                                <input class="form-check-input" type="checkbox" name="remember" id="customSwitchSuccess" {{ old('remember') ? 'checked' : '' }} />
                                <label class="form-check-label" for="customSwitchSuccess">Remember me</label>
                            </div>
                        </div>
                        <div class="col-sm-6 text-end">
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-muted font-13">Forgot password?</a>
                            @endif
                        </div>
                    </div>
                    <div class="form-group mb-0 row">
                        <div class="col-12">
                            <div class="d-grid mt-3">
                                <button class="btn btn-primary" type="submit">Log In <i class="icofont-login ms-1"></i></button>
                            </div>
                        </div>
                    </div>
                </form>

                <div class="text-center mb-2">
                    <p class="text-muted">
                        Don&apos;t have an account ?
                        <a href="{{ route('register') }}" class="text-primary ms-2">Free Register</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
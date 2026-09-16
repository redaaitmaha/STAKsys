<x-guest-layout>
    <div class="col-lg-4 mx-auto">
        <div class="card">
            <div class="card-body p-0 bg-black auth-header-box rounded-top">
                <div class="text-center p-3">
                    <a href="/" class="logo logo-admin">
                        <x-stak-logo variant="full_mono_white" height="50" alt="STAK" class="auth-logo" />
                    </a>
                    <h4 class="mt-3 mb-1 fw-semibold text-white fs-18">Confirm Password</h4>
                    <p class="text-muted fw-medium mb-0">This is a secure area of the application.</p>
                </div>
            </div>
            <div class="card-body pt-0">
                <div class="mb-4 text-muted">Please confirm your password before continuing.</div>

                <form method="POST" action="{{ route('password.confirm') }}" class="my-4">
                    @csrf

                    <div class="form-group mb-2">
                        <label for="password" class="form-label">Password</label>
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                               class="form-control @error('password') is-invalid @enderror" placeholder="Enter your password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-1" />
                    </div>

                    <div class="form-group mb-0 row">
                        <div class="col-12">
                            <div class="d-grid mt-3">
                                <button class="btn btn-primary" type="submit">Confirm <i class="icofont-check-circled ms-1"></i></button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
<x-guest-layout>
    <div class="col-lg-4 mx-auto">
        <div class="card">
            <div class="card-body p-0 bg-black auth-header-box rounded-top">
                <div class="text-center p-3">
                    <a href="/" class="logo logo-admin">
                        <x-stak-logo variant="full_mono_white" height="50" alt="STAK" class="auth-logo" />
                    </a>
                    <h4 class="mt-3 mb-1 fw-semibold text-white fs-18">Verify Email</h4>
                    <p class="text-muted fw-medium mb-0">Confirm your email address.</p>
                </div>
            </div>
            <div class="card-body pt-0">
                <div class="mb-4 text-muted">
                    Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn't receive the email, we will gladly send you another.
                </div>

                @if (session('status') == 'verification-link-sent')
                    <div class="alert alert-success">
                        A new verification link has been sent to the email address you provided during registration.
                    </div>
                @endif

                <div class="d-flex justify-content-between mt-4">
                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <button class="btn btn-primary" type="submit">Resend Verification Email</button>
                    </form>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-light">Log Out</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
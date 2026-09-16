<form method="post" action="{{ route('password.update') }}">
    @csrf
    @method('put')

    <div class="form-group mb-3 row">
        <label class="col-xl-3 col-lg-3 text-end mb-lg-0 align-self-center form-label">Current Password</label>
        <div class="col-lg-9 col-xl-8">
            <input id="update_password_current_password" name="current_password" type="password" class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" autocomplete="current-password">
            <x-input-error :messages="$errors->updatePassword->get('current_password')" />
        </div>
    </div>

    <div class="form-group mb-3 row">
        <label class="col-xl-3 col-lg-3 text-end mb-lg-0 align-self-center form-label">New Password</label>
        <div class="col-lg-9 col-xl-8">
            <input id="update_password_password" name="password" type="password" class="form-control @error('password', 'updatePassword') is-invalid @enderror" autocomplete="new-password">
            <x-input-error :messages="$errors->updatePassword->get('password')" />
        </div>
    </div>

    <div class="form-group mb-3 row">
        <label class="col-xl-3 col-lg-3 text-end mb-lg-0 align-self-center form-label">Confirm Password</label>
        <div class="col-lg-9 col-xl-8">
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-control @error('password_confirmation', 'updatePassword') is-invalid @enderror" autocomplete="new-password">
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" />
        </div>
    </div>

    <div class="form-group row">
        <div class="col-lg-9 col-xl-8 offset-lg-3">
            <button type="submit" class="btn btn-primary"><i class="icofont-lock me-1"></i> Change Password</button>
        </div>
    </div>
</form>
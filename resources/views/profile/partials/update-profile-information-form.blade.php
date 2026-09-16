<form id="send-verification" method="post" action="{{ route('verification.send') }}">
    @csrf
</form>

<form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data">
    @csrf
    @method('patch')

    <div class="form-group mb-3 row">
        <label class="col-xl-3 col-lg-3 text-end mb-lg-0 align-self-center form-label">Profile Picture</label>
        <div class="col-lg-9 col-xl-8">
            <div x-data="{ preview: '{{ $user->avatarUrl() }}' }" class="d-flex align-items-center gap-3">
                <img :src="preview" alt="Avatar" class="thumb-xl rounded-circle border" style="width:72px;height:72px;object-fit:cover">
                <div>
                    <input type="file" name="avatar" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
                           @change="preview = URL.createObjectURL($event.target.files[0])"
                           class="form-control form-control-sm @error('avatar') is-invalid @enderror">
                    <x-input-error :messages="$errors->get('avatar')" />
                    <span class="form-text text-muted fs-12">JPG, PNG, GIF or WebP. Max 2 MB.</span>
                </div>
            </div>
        </div>
    </div>

    <div class="form-group mb-3 row">
        <label class="col-xl-3 col-lg-3 text-end mb-lg-0 align-self-center form-label">Studio Logo <span class="text-muted fs-12">(used on PDF invoices)</span></label>
        <div class="col-lg-9 col-xl-8">
            <div x-data="{ preview: '{{ $user->logoUrl() }}' }" class="d-flex align-items-center gap-3">
                <img :src="preview" alt="Logo" class="border rounded bg-white" style="width:72px;height:72px;object-fit:contain">
                <div>
                    <input type="file" name="logo" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
                           @change="preview = URL.createObjectURL($event.target.files[0])"
                           class="form-control form-control-sm @error('logo') is-invalid @enderror">
                    <x-input-error :messages="$errors->get('logo')" />
                    <span class="form-text text-muted fs-12">JPG, PNG, GIF or WebP. Max 2 MB.</span>
                </div>
            </div>
        </div>
    </div>

    <div class="form-group mb-3 row">
        <label class="col-xl-3 col-lg-3 text-end mb-lg-0 align-self-center form-label">Studio / Brand Name</label>
        <div class="col-lg-9 col-xl-8">
            <input id="brand_name" name="brand_name" type="text" class="form-control @error('brand_name') is-invalid @enderror" value="{{ old('brand_name', $user->brand_name) }}" placeholder="e.g. STAK Studio">
            <x-input-error :messages="$errors->get('brand_name')" />
        </div>
    </div>

    <div class="form-group mb-3 row">
        <label class="col-xl-3 col-lg-3 text-end mb-lg-0 align-self-center form-label">Studio Address</label>
        <div class="col-lg-9 col-xl-8">
            <input id="brand_address" name="brand_address" type="text" class="form-control @error('brand_address') is-invalid @enderror" value="{{ old('brand_address', $user->brand_address) }}" placeholder="e.g. 12 Rue des Artisans, Casablanca">
            <x-input-error :messages="$errors->get('brand_address')" />
        </div>
    </div>

    <div class="form-group mb-3 row">
        <label class="col-xl-3 col-lg-3 text-end mb-lg-0 align-self-center form-label">Studio Phone</label>
        <div class="col-lg-9 col-xl-8">
            <input id="brand_phone" name="brand_phone" type="text" class="form-control @error('brand_phone') is-invalid @enderror" value="{{ old('brand_phone', $user->brand_phone) }}" placeholder="e.g. +212 6 00 00 00 00">
            <x-input-error :messages="$errors->get('brand_phone')" />
        </div>
    </div>

    <div class="form-group mb-3 row">
        <label class="col-xl-3 col-lg-3 text-end mb-lg-0 align-self-center form-label">Invoice Currency <span class="text-muted fs-12">(shown on PDF invoices)</span></label>
        <div class="col-lg-9 col-xl-8">
            <select id="currency" name="currency" class="form-select @error('currency') is-invalid @enderror">
                @foreach (['MAD', 'USD', 'EUR', 'GBP', 'CHF', 'CAD', 'AUD', 'JPY', 'CNY', 'AED', 'SAR', 'TND', 'DZD', 'EGP'] as $code)
                    <option value="{{ $code }}" @selected(old('currency', $user->currency ?? 'MAD') === $code)>{{ $code }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('currency')" />
        </div>
    </div>

    <div class="form-group mb-3 row">
        <label class="col-xl-3 col-lg-3 text-end mb-lg-0 align-self-center form-label">Tax ID / VAT Number</label>
        <div class="col-lg-9 col-xl-8">
            <input id="tax_id" name="tax_id" type="text" class="form-control @error('tax_id') is-invalid @enderror" value="{{ old('tax_id', $user->tax_id) }}" placeholder="e.g. ICE / VAT / IF number">
            <x-input-error :messages="$errors->get('tax_id')" />
        </div>
    </div>

    <div class="form-group mb-3 row">
        <label class="col-xl-3 col-lg-3 text-end mb-lg-0 align-self-center form-label">Payment Details <span class="text-muted fs-12">(printed on invoices)</span></label>
        <div class="col-lg-9 col-xl-8">
            <textarea id="bank_details" name="bank_details" rows="3" class="form-control @error('bank_details') is-invalid @enderror" placeholder="Bank name, IBAN / RIB, account holder — shown in the Payment Details block on invoice PDFs">{{ old('bank_details', $user->bank_details) }}</textarea>
            <x-input-error :messages="$errors->get('bank_details')" />
        </div>
    </div>

    <div class="form-group mb-3 row">
        <label class="col-xl-3 col-lg-3 text-end mb-lg-0 align-self-center form-label">Name</label>
        <div class="col-lg-9 col-xl-8">
            <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
            <x-input-error :messages="$errors->get('name')" />
        </div>
    </div>

    <div class="form-group mb-3 row">
        <label class="col-xl-3 col-lg-3 text-end mb-lg-0 align-self-center form-label">Email Address</label>
        <div class="col-lg-9 col-xl-8">
            <div class="input-group">
                <span class="input-group-text"><i class="icofont-envelope"></i></span>
                <input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required autocomplete="username">
            </div>
            <x-input-error :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <p class="text-muted fs-12 mt-2 mb-0">
                    {{ __('Your email address is unverified.') }}
                    <button form="send-verification" class="text-primary fw-medium border-0 bg-transparent p-0">{{ __('Click here to re-send the verification email.') }}</button>
                </p>
                @if (session('status') === 'verification-link-sent')
                    <p class="text-success fs-12 mt-1 mb-0">{{ __('A new verification link has been sent to your email address.') }}</p>
                @endif
            @endif
        </div>
    </div>

    <div class="form-group row">
        <div class="col-lg-9 col-xl-8 offset-lg-3">
            <button type="submit" class="btn btn-primary"><i class="icofont-save me-1"></i> Save Changes</button>
        </div>
    </div>
</form>
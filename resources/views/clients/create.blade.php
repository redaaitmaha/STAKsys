<x-app-layout>
    @section('title', 'Create Client')

    <x-slot name="header">
        <h4 class="mb-0 fw-semibold">Create Client</h4>
    </x-slot>

    <div class="container">
        <x-modal name="createClient" title="Create Client" size="lg" :open="true" :dismissible="false">
            <form id="create-client-form" method="POST" action="{{ route('clients.store') }}">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                               class="form-control @error('name') is-invalid @enderror" placeholder="Client name">
                        <x-input-error :messages="$errors->get('name')" />
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror" placeholder="email@example.com">
                        <x-input-error :messages="$errors->get('email')" />
                    </div>
                    <div class="col-md-6">
                        <label for="phone" class="form-label">Phone</label>
                        <input id="phone" name="phone" type="text" value="{{ old('phone') }}"
                               class="form-control @error('phone') is-invalid @enderror" placeholder="+1 555 000 0000">
                        <x-input-error :messages="$errors->get('phone')" />
                    </div>
                    <div class="col-md-6">
                        <label for="company" class="form-label">Company</label>
                        <input id="company" name="company" type="text" value="{{ old('company') }}"
                               class="form-control @error('company') is-invalid @enderror" placeholder="Company name">
                        <x-input-error :messages="$errors->get('company')" />
                    </div>
                    <div class="col-12">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea id="notes" name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
                        <x-input-error :messages="$errors->get('notes')" />
                    </div>
                </div>
            </form>

            <x-slot name="footer">
                <a href="{{ route('clients.index') }}" class="btn btn-light">Cancel</a>
                <button type="submit" form="create-client-form" class="btn btn-primary"><i class="icofont-save me-1"></i> Save Client</button>
            </x-slot>
        </x-modal>
    </div>
</x-app-layout>
<x-app-layout>
    @section('title', 'Edit Client')

    <x-slot name="header">
        <h4 class="mb-0 fw-semibold">Edit Client</h4>
    </x-slot>

    <div class="container">
        @php
            $projectCount = $client->projects()->count();
            $taskCount = $client->tasks()->count();
            $invoiceCount = $client->invoices()->count();
            $paymentCount = $client->invoices()->withCount('payments')->get()->sum('payments_count');
        @endphp

        <x-modal name="editClient" title="Edit Client" size="lg" :open="true" :dismissible="false">
            <form id="edit-client-form" method="POST" action="{{ route('clients.update', $client) }}">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                        <input id="name" name="name" type="text" value="{{ old('name', $client->name) }}" required autofocus
                               class="form-control @error('name') is-invalid @enderror">
                        <x-input-error :messages="$errors->get('name')" />
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $client->email) }}"
                               class="form-control @error('email') is-invalid @enderror">
                        <x-input-error :messages="$errors->get('email')" />
                    </div>
                    <div class="col-md-6">
                        <label for="phone" class="form-label">Phone</label>
                        <input id="phone" name="phone" type="text" value="{{ old('phone', $client->phone) }}"
                               class="form-control @error('phone') is-invalid @enderror">
                        <x-input-error :messages="$errors->get('phone')" />
                    </div>
                <div class="col-md-6">
                    <label for="company" class="form-label">Company</label>
                    <input id="company" name="company" type="text" value="{{ old('company', $client->company) }}"
                           class="form-control @error('company') is-invalid @enderror">
                    <x-input-error :messages="$errors->get('company')" />
                </div>
                <div class="col-md-6">
                    <label for="tax_id" class="form-label">Tax ID / VAT Number</label>
                    <input id="tax_id" name="tax_id" type="text" value="{{ old('tax_id', $client->tax_id) }}"
                           class="form-control @error('tax_id') is-invalid @enderror" placeholder="e.g. ICE / VAT / IF number">
                    <x-input-error :messages="$errors->get('tax_id')" />
                </div>
                    <div class="col-12">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea id="notes" name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $client->notes) }}</textarea>
                        <x-input-error :messages="$errors->get('notes')" />
                    </div>
                </div>
            </form>

            <x-slot name="footer">
                <button type="button" class="btn btn-outline-danger me-auto" onclick="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'deleteClient'}))">
                    <i class="icofont-trash me-1"></i> Delete
                </button>
                <a href="{{ route('clients.show', $client) }}" class="btn btn-light">Cancel</a>
                <button type="submit" form="edit-client-form" class="btn btn-primary"><i class="icofont-save me-1"></i> Update Client</button>
            </x-slot>
        </x-modal>

        <x-modal name="deleteClient" title="Delete Client" size="sm" variant="danger">
            <p class="fw-semibold text-danger mb-2">Delete {{ $client->name }}?</p>
            <p class="text-muted mb-0">
                This action cannot be undone. Deleting this client will also delete
                {{ $projectCount }} project{{ $projectCount !== 1 ? 's' : '' }},
                {{ $taskCount }} task{{ $taskCount !== 1 ? 's' : '' }},
                {{ $invoiceCount }} invoice{{ $invoiceCount !== 1 ? 's' : '' }}, and
                {{ $paymentCount }} payment{{ $paymentCount !== 1 ? 's' : '' }}.
            </p>

            <form id="delete-client-form" method="POST" action="{{ route('clients.destroy', $client) }}">
                @csrf
                @method('DELETE')
            </form>

            <x-slot name="footer">
                <button type="button" class="btn btn-light" @click="$dispatch('close-modal', 'deleteClient')">Cancel</button>
                <button type="submit" form="delete-client-form" class="btn btn-danger"><i class="icofont-trash me-1"></i> Delete Client</button>
            </x-slot>
        </x-modal>
    </div>
</x-app-layout>
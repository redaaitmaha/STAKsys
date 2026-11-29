<x-app-layout>
    @section('title', 'Edit Client')

    @php
        $projectCount = $client->projects()->count();
        $taskCount = $client->tasks()->count();
        $invoiceCount = $client->invoices()->count();
        $paymentCount = $client->invoices()->withCount('payments')->get()->sum('payments_count');
    @endphp

    <x-slot name="header">
        <x-ui.page-header :title="'Edit ' . $client->name">
            <x-slot name="breadcrumbs">
                <x-ui.breadcrumbs :items="[
                    ['label' => 'Clients', 'url' => route('clients.index')],
                    ['label' => $client->name, 'url' => route('clients.show', $client)],
                    ['label' => 'Edit', 'url' => null],
                ]" />
            </x-slot>
            <x-slot name="actions">
                <x-ui.button variant="secondary" :href="route('clients.show', $client)" icon="eye">View client</x-ui.button>
            </x-slot>
        </x-ui.page-header>
    </x-slot>

    <div class="container">
        <x-ui.card>
            <form id="edit-client-form" method="POST" action="{{ route('clients.update', $client) }}">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <x-ui.field label="Name" name="name" required>
                            <input id="name" name="name" type="text" value="{{ old('name', $client->name) }}" required autofocus
                                   class="form-control @error('name') is-invalid @enderror">
                        </x-ui.field>
                    </div>
                    <div class="col-md-6">
                        <x-ui.field label="Email (optional)" name="email">
                            <input id="email" name="email" type="email" value="{{ old('email', $client->email) }}"
                                   class="form-control @error('email') is-invalid @enderror">
                        </x-ui.field>
                    </div>
                    <div class="col-md-6">
                        <x-ui.field label="Phone (optional)" name="phone">
                            <input id="phone" name="phone" type="text" value="{{ old('phone', $client->phone) }}"
                                   class="form-control @error('phone') is-invalid @enderror">
                        </x-ui.field>
                    </div>
                    <div class="col-md-6">
                        <x-ui.field label="Company (optional)" name="company">
                            <input id="company" name="company" type="text" value="{{ old('company', $client->company) }}"
                                   class="form-control @error('company') is-invalid @enderror">
                        </x-ui.field>
                    </div>
                    <div class="col-md-6">
                        <x-ui.field label="Tax ID / VAT Number (optional)" name="tax_id">
                            <input id="tax_id" name="tax_id" type="text" value="{{ old('tax_id', $client->tax_id) }}"
                                   class="form-control @error('tax_id') is-invalid @enderror" placeholder="e.g. ICE / VAT / IF number">
                        </x-ui.field>
                    </div>
                    <div class="col-12">
                        <x-ui.field label="Notes (optional)" name="notes">
                            <textarea id="notes" name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $client->notes) }}</textarea>
                        </x-ui.field>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center gap-2 mt-4 pt-3 border-top">
                    <x-ui.button variant="outline-danger" icon="trash" x-on:click="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'deleteClient'}))">
                        Delete
                    </x-ui.button>
                    <div class="d-flex gap-2">
                        <x-ui.button variant="secondary" :href="route('clients.show', $client)">Cancel</x-ui.button>
                        <x-ui.submit-button form="edit-client-form" label="Update Client" />
                    </div>
                </div>
            </form>
        </x-ui.card>
    </div>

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
            <x-ui.button variant="secondary" x-on:click="$dispatch('close-modal', 'deleteClient')">Cancel</x-ui.button>
            <x-ui.submit-button form="delete-client-form" variant="danger" icon="trash" label="Delete Client" saving-label="Deleting…" />
        </x-slot>
    </x-modal>
</x-app-layout>

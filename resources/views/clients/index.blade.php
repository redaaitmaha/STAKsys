<x-app-layout>
    @section('title', 'Clients')

    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <h4 class="mb-0 fw-semibold">Clients</h4>
                <p class="text-muted mb-0">People you work with.</p>
            </div>
            <div class="d-flex gap-2">
                <div class="dropdown">
                    <button type="button" class="btn btn-light border dropdown-toggle" data-bs-toggle="dropdown" role="button">
                        <i class="icofont-file-export me-1"></i> Export <span class="caret"></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('export.clients') }}"><i class="icofont-file-csv me-2"></i>Export CSV</a></li>
                    </ul>
                </div>
                <button type="button" class="btn btn-primary" onclick="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'createClient'}))">
                    <i class="icofont-plus me-1"></i> New Client
                </button>
            </div>
        </div>
    </x-slot>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body p-0">
                    <div class="p-3 border-bottom">
                        <form method="GET" action="{{ route('clients.index') }}" class="d-flex gap-2">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search clients..."
                                   class="form-control" style="max-width: 320px;">
                            <button class="btn btn-light" type="submit"><i class="icofont-search"></i></button>
                        </form>
                    </div>

                    <div
                        x-data="{ loading: true }"
                        x-init="setTimeout(() => loading = false, 500)"
                    >
                        <div x-show="loading" class="p-3">
                            <x-skeleton variant="table-row" count="6" />
                        </div>

                        <div x-show="!loading" x-cloak>
                            @if ($clients->isEmpty())
                                <div class="p-3">
                                    <x-empty-state
                                        title="No clients yet"
                                        message="Add your first one to get started."
                                        icon="icofont-users"
                                        trigger="createClient"
                                        actionLabel="+ New Client"
                                    />
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Company</th>
                                                <th class="text-center">Projects</th>
                                                <th class="text-center">Invoices</th>
                                                <th class="text-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($clients as $client)
                                                <tr>
                                                    <td><a href="{{ route('clients.show', $client) }}" class="text-body fw-medium">{{ $client->name }}</a></td>
                                                    <td>{{ $client->email ?? '—' }}</td>
                                                    <td>{{ $client->company ?? '—' }}</td>
                                                    <td class="text-center">{{ $client->projects_count }}</td>
                                                    <td class="text-center">{{ $client->invoices_count }}</td>
                                                    <x-table-actions
                                                        :viewRoute="route('clients.show', $client)"
                                                        :editRoute="route('clients.edit', $client)"
                                                        :deleteRoute="route('clients.destroy', $client)"
                                                        :name="$client->name"
                                                    />
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                @if (! $clients->isEmpty())
                    <div class="card-footer bg-transparent">
                        {{ $clients->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <x-modal name="createClient" title="Create Client" size="lg" :open="(bool) $errors->any()" :dismissible="true">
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
                <div class="col-md-6">
                    <label for="tax_id" class="form-label">Tax ID / VAT Number</label>
                    <input id="tax_id" name="tax_id" type="text" value="{{ old('tax_id') }}"
                           class="form-control @error('tax_id') is-invalid @enderror" placeholder="e.g. ICE / VAT / IF number">
                    <x-input-error :messages="$errors->get('tax_id')" />
                </div>
                <div class="col-12">
                    <label for="notes" class="form-label">Notes</label>
                    <textarea id="notes" name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
                    <x-input-error :messages="$errors->get('notes')" />
                </div>
            </div>
        </form>
        <x-slot name="footer">
            <button type="button" class="btn btn-light" @click="$dispatch('close-modal', 'createClient')">Cancel</button>
            <button type="submit" form="create-client-form" class="btn btn-primary"><i class="icofont-save me-1"></i> Save Client</button>
        </x-slot>
    </x-modal>
</x-app-layout>
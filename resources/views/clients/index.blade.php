<x-app-layout>
    @section('title', 'Clients')

    <x-slot name="header">
        <x-ui.page-header title="Clients" subtitle="People you work with.">
            <x-slot name="breadcrumbs">
                <x-ui.breadcrumbs :items="[
                    ['label' => 'Dashboard', 'url' => route('dashboard')],
                    ['label' => 'Clients', 'url' => null],
                ]" />
            </x-slot>
            <x-slot name="actions">
                <div class="dropdown">
                    <x-ui.button variant="secondary" class="dropdown-toggle" data-bs-toggle="dropdown" role="button" aria-expanded="false">
                        <i class="icofont-external me-1" aria-hidden="true"></i> Export
                    </x-ui.button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="{{ route('export.clients') }}">
                                <i class="icofont-file-excel me-2" aria-hidden="true"></i>Export CSV
                            </a>
                        </li>
                    </ul>
                </div>

                <x-ui.button icon="plus" x-on:click="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'createClient'}))">
                    New Client
                </x-ui.button>
            </x-slot>
        </x-ui.page-header>
    </x-slot>

    <x-ui.card flush>
        <div class="p-3 border-bottom">
            <form method="GET" action="{{ route('clients.index') }}" class="d-flex gap-2" role="search">
                <label for="client-search" class="visually-hidden">Search clients</label>
                <input id="client-search" type="search" name="search" value="{{ request('search') }}"
                       placeholder="Search clients..." class="form-control" style="max-width: 320px;">
                <x-ui.button variant="secondary" type="submit" aria-label="Search clients">
                    <i class="icofont-search" aria-hidden="true"></i>
                </x-ui.button>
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
                    <x-ui.table>
                        <x-slot name="head">
                            <th>Name</th>
                            <th>Email</th>
                            <th>Company</th>
                            <th class="text-center">Projects</th>
                            <th class="text-center">Invoices</th>
                            <th class="text-center">Portal</th>
                            <th class="text-end">Actions</th>
                        </x-slot>
                        <x-slot name="body">
                            @foreach ($clients as $client)
                                <tr>
                                    <td><a href="{{ route('clients.show', $client) }}" class="text-body fw-medium">{{ $client->name }}</a></td>
                                    <td>{{ $client->email ?? '—' }}</td>
                                    <td>{{ $client->company ?? '—' }}</td>
                                    <td class="text-center">{{ $client->projects_count }}</td>
                                    <td class="text-center">{{ $client->invoices_count }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-{{ $client->portalStatusColor() }}-subtle text-{{ $client->portalStatusColor() }}">
                                            {{ $client->portalStatusLabel() }}
                                        </span>
                                    </td>
                                    <x-table-actions
                                        :viewRoute="route('clients.show', $client)"
                                        :editRoute="route('clients.edit', $client)"
                                        :deleteRoute="route('clients.destroy', $client)"
                                        :name="$client->name"
                                    />
                                </tr>
                            @endforeach
                        </x-slot>
                    </x-ui.table>
                @endif
            </div>
        </div>

        @if (! $clients->isEmpty())
            <x-slot name="footer">
                {{ $clients->links() }}
            </x-slot>
        @endif
    </x-ui.card>

    <x-modal name="createClient" title="Create Client" size="lg"
             :open="request()->boolean('new') || $errors->hasAny(['name', 'email', 'phone', 'company', 'tax_id', 'notes', 'portal_password'])"
             :dismissible="true">
        <form id="create-client-form" method="POST" action="{{ route('clients.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <x-ui.field label="Name" name="name" required>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                               class="form-control @error('name') is-invalid @enderror" placeholder="Client name">
                    </x-ui.field>
                </div>
                <div class="col-md-6">
                    <x-ui.field label="Email (optional)" name="email">
                        <input id="email" name="email" type="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror" placeholder="email@example.com">
                    </x-ui.field>
                </div>
                <div class="col-md-6">
                    <x-ui.field label="Phone (optional)" name="phone">
                        <input id="phone" name="phone" type="text" value="{{ old('phone') }}"
                               class="form-control @error('phone') is-invalid @enderror" placeholder="+1 555 000 0000">
                    </x-ui.field>
                </div>
                <div class="col-md-6">
                    <x-ui.field label="Company (optional)" name="company">
                        <input id="company" name="company" type="text" value="{{ old('company') }}"
                               class="form-control @error('company') is-invalid @enderror" placeholder="Company name">
                    </x-ui.field>
                </div>
                <div class="col-md-6">
                    <x-ui.field label="Tax ID / VAT Number (optional)" name="tax_id">
                        <input id="tax_id" name="tax_id" type="text" value="{{ old('tax_id') }}"
                               class="form-control @error('tax_id') is-invalid @enderror" placeholder="e.g. ICE / VAT / IF number">
                    </x-ui.field>
                </div>
                <div class="col-12">
                    <x-ui.field label="Notes (optional)" name="notes">
                        <textarea id="notes" name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
                    </x-ui.field>
                </div>

                {{-- Portal access is optional here so a client and their
                     login can be created in one pass. --}}
                <div class="col-12"><hr class="my-1"></div>
                <div class="col-12">
                    <p class="fw-medium mb-1">Portal access</p>
                    <p class="text-muted fs-12 mb-0">
                        Optional. Set a password and share it yourself, or email an invitation.
                        A password here wins — no invitation is emailed.
                    </p>
                </div>
                <div class="col-md-6">
                    <x-ui.field label="Password" name="portal_password" help="At least 8 characters. Never emailed.">
                        <input id="portal_password" name="portal_password" type="password" autocomplete="new-password"
                               placeholder="Leave blank to skip"
                               class="form-control @error('portal_password') is-invalid @enderror">
                    </x-ui.field>
                </div>
                <div class="col-md-6">
                    <div class="form-check mt-md-4 pt-md-1">
                        <input class="form-check-input" type="checkbox" value="1"
                               id="send_invite" name="send_invite" @checked(old('send_invite'))>
                        <label class="form-check-label" for="send_invite">
                            Email a portal invitation instead
                        </label>
                        <p class="text-muted fs-12 mb-0">Needs an email address above.</p>
                    </div>
                </div>
            </div>
        </form>
        <x-slot name="footer">
            <x-ui.button variant="secondary" x-on:click="$dispatch('close-modal', 'createClient')">Cancel</x-ui.button>
            <x-ui.submit-button form="create-client-form" label="Save Client" />
        </x-slot>
    </x-modal>
</x-app-layout>

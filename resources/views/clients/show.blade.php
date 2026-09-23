<x-app-layout>
    @section('title', $client->name)

    @php
        $projectCount = $client->projects()->count();
        $taskCount = $client->tasks()->count();
        $invoiceCount = $client->invoices()->count();
        $paymentCount = $client->invoices()->withCount('payments')->get()->sum('payments_count');
    @endphp

    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <x-ui.breadcrumbs :items="[
                    ['label' => 'Clients', 'url' => route('clients.index')],
                    ['label' => $client->name, 'url' => null],
                ]" />
                <h4 class="mb-0 fw-semibold">{{ $client->name }}</h4>
            </div>
            <div class="d-flex gap-2">
                <form method="POST" action="{{ route('messages.start') }}">
                    @csrf
                    <input type="hidden" name="client_id" value="{{ $client->id }}">
                    <button type="submit" class="btn btn-light border">
                        <i class="icofont-envelope me-1"></i> Message
                    </button>
                </form>
                <button type="button" class="btn btn-primary" onclick="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'editClient'}))">
                    <i class="icofont-edit me-1"></i> Edit
                </button>
            </div>
        </div>
    </x-slot>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row g-4 text-center text-md-start">
                        <div class="col-6 col-md-3">
                            <p class="text-muted mb-1 fs-13">Email</p>
                            <p class="fw-medium mb-0">{{ $client->email ?? '—' }}</p>
                        </div>
                        <div class="col-6 col-md-3">
                            <p class="text-muted mb-1 fs-13">Phone</p>
                            <p class="fw-medium mb-0">{{ $client->phone ?? '—' }}</p>
                        </div>
                        <div class="col-6 col-md-3">
                            <p class="text-muted mb-1 fs-13">Company</p>
                            <p class="fw-medium mb-0">{{ $client->company ?? '—' }}</p>
                        </div>
                        <div class="col-6 col-md-3">
                            <p class="text-muted mb-1 fs-13">Notes</p>
                            <p class="fw-medium mb-0">{{ $client->notes ?? '—' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{--
        Portal access — one place to see and change whether this client can
        sign in, with a shareable link for clients who never check email.
    --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <h5 class="card-title mb-0">Portal access</h5>
                    <span class="badge bg-{{ $client->portalStatusColor() }}-subtle text-{{ $client->portalStatusColor() }}">
                        {{ $client->portalStatusLabel() }}
                    </span>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-3">
                        @if ($client->portalStatus() === \App\Models\Client::PORTAL_ACTIVE)
                            {{ $client->name }} can sign in to the portal with a password you hold. Passwords are never emailed — share it however you usually reach them.
                        @elseif ($client->portalStatus() === \App\Models\Client::PORTAL_INVITED)
                            An invite link is waiting to be used. Send it by email, or copy it below and share it however you like.
                        @else
                            {{ $client->name }} has no portal access yet. Set a password yourself, or send them a link to choose one.
                        @endif
                    </p>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <x-copy-field
                                label="Login page"
                                :value="$client->portalLoginUrl()"
                            />
                        </div>

                        @if ($client->portalSetupUrl())
                            <div class="col-md-6">
                                <x-copy-field
                                    label="Invite link"
                                    :value="$client->portalSetupUrl()"
                                    help="Single-use. The link disappears once they set a password."
                                />
                            </div>
                        @endif
                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-3 pt-3 border-top">
                        @if ($client->portalStatus() === \App\Models\Client::PORTAL_NONE)
                            <button type="button" class="btn btn-primary"
                                    onclick="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'portalPassword'}))">
                                <i class="icofont-key me-1"></i> Set a password
                            </button>

                            <form method="POST" action="{{ route('clients.portal-link', $client) }}">
                                @csrf
                                <button type="submit" class="btn btn-light border">
                                    <i class="icofont-link me-1"></i> Create invite link
                                </button>
                            </form>

                            <form method="POST" action="{{ route('clients.invite', $client) }}">
                                @csrf
                                <button type="submit" class="btn btn-light border" @disabled(blank($client->email))>
                                    <i class="icofont-paper-plane me-1"></i> Email invitation
                                </button>
                            </form>
                        @elseif ($client->portalStatus() === \App\Models\Client::PORTAL_INVITED)
                            <button type="button" class="btn btn-primary"
                                    onclick="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'portalPassword'}))">
                                <i class="icofont-key me-1"></i> Set a password instead
                            </button>

                            <form method="POST" action="{{ route('clients.invite', $client) }}">
                                @csrf
                                <button type="submit" class="btn btn-light border" @disabled(blank($client->email))>
                                    <i class="icofont-paper-plane me-1"></i> Email invitation again
                                </button>
                            </form>

                            <button type="button" class="btn btn-outline-danger ms-md-auto"
                                    onclick="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'portalRevoke'}))">
                                <i class="icofont-close-circled me-1"></i> Cancel invite
                            </button>
                        @else
                            <button type="button" class="btn btn-primary"
                                    onclick="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'portalPassword'}))">
                                <i class="icofont-key me-1"></i> Change password
                            </button>

                            <button type="button" class="btn btn-outline-danger ms-md-auto"
                                    onclick="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'portalRevoke'}))">
                                <i class="icofont-close-circled me-1"></i> Remove portal access
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title mb-0">Projects</h5>
                    <a href="{{ route('projects.create', ['client' => $client]) }}" class="text-primary fs-12">+ New project</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Status</th>
                                    <th class="text-end">Budget</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($client->projects as $project)
                                    <tr>
                                        <td><a href="{{ route('projects.show', $project) }}" class="text-body fw-medium">{{ $project->name }}</a></td>
                                        <td><x-status-badge :status="$project->status" /></td>
                                        <td class="text-end">{{ $project->budget !== null ? number_format($project->budget, 2) : '—' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3"><x-empty-state title="No projects yet" message="Create a project for this client to start tracking work." icon="icofont-briefcase" actionRoute="{{ route('projects.create', ['client' => $client]) }}" actionLabel="+ New project" compact /></td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title mb-0">Invoices</h5>
                    <a href="{{ route('invoices.create', ['client' => $client]) }}" class="text-primary fs-12">+ New invoice</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Number</th>
                                    <th>Status</th>
                                    <th class="text-end">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($client->invoices as $invoice)
                                    @php $displayStatus = $invoice->displayStatus(); @endphp
                                    <tr>
                                        <td><a href="{{ route('invoices.show', $invoice) }}" class="text-body fw-medium">{{ $invoice->number }}</a></td>
                                        <td><x-status-badge :status="$displayStatus" /></td>
                                        <td class="text-end">{{ number_format($invoice->amount, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3"><x-empty-state title="No invoices yet" message="Bill this client for work delivered." icon="icofont-bill" actionRoute="{{ route('invoices.create', ['client' => $client]) }}" actionLabel="+ New invoice" compact /></td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <x-modal name="editClient" title="Edit Client" size="lg"
             :open="$errors->hasAny(['name', 'email', 'phone', 'company', 'tax_id', 'notes'])"
             :dismissible="true">
        <form id="edit-client-form" method="POST" action="{{ route('clients.update', $client) }}">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="name" class="form-label">Name</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $client->name) }}" required class="form-control @error('name') is-invalid @enderror">
                    <x-input-error :messages="$errors->get('name')" />
                </div>
                <div class="col-md-6">
                    <label for="email" class="form-label">Email (optional)</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $client->email) }}" class="form-control @error('email') is-invalid @enderror">
                    <x-input-error :messages="$errors->get('email')" />
                </div>
                <div class="col-md-6">
                    <label for="phone" class="form-label">Phone (optional)</label>
                    <input id="phone" name="phone" type="text" value="{{ old('phone', $client->phone) }}" class="form-control @error('phone') is-invalid @enderror">
                    <x-input-error :messages="$errors->get('phone')" />
                </div>
                <div class="col-md-6">
                    <label for="company" class="form-label">Company (optional)</label>
                    <input id="company" name="company" type="text" value="{{ old('company', $client->company) }}" class="form-control @error('company') is-invalid @enderror">
                    <x-input-error :messages="$errors->get('company')" />
                </div>
                <div class="col-md-6">
                    <label for="tax_id" class="form-label">Tax ID / VAT Number (optional)</label>
                    <input id="tax_id" name="tax_id" type="text" value="{{ old('tax_id', $client->tax_id) }}" class="form-control @error('tax_id') is-invalid @enderror" placeholder="e.g. ICE / VAT / IF number">
                    <x-input-error :messages="$errors->get('tax_id')" />
                </div>
                <div class="col-12">
                    <label for="notes" class="form-label">Notes (optional)</label>
                    <textarea id="notes" name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $client->notes) }}</textarea>
                    <x-input-error :messages="$errors->get('notes')" />
                </div>
            </div>
        </form>
        <x-slot name="footer">
            <button type="button" class="btn btn-outline-danger me-auto" onclick="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'deleteClient'}))"><i class="icofont-trash me-1"></i> Delete</button>
            <button type="button" class="btn btn-light" @click="$dispatch('close-modal', 'editClient')">Cancel</button>
            <x-ui.submit-button form="edit-client-form" label="Update Client" />
        </x-slot>
    </x-modal>

    <x-modal name="deleteClient" title="Delete Client" size="sm" variant="danger">
        <p class="fw-semibold text-danger mb-2">Delete {{ $client->name }}?</p>
        <p class="text-muted mb-0">This action cannot be undone. Deleting this client will also delete {{ $projectCount }} project{{ $projectCount !== 1 ? 's' : '' }}, {{ $taskCount }} task{{ $taskCount !== 1 ? 's' : '' }}, {{ $invoiceCount }} invoice{{ $invoiceCount !== 1 ? 's' : '' }}, and {{ $paymentCount }} payment{{ $paymentCount !== 1 ? 's' : '' }}.</p>
        <form id="delete-client-form" method="POST" action="{{ route('clients.destroy', $client) }}">
            @csrf @method('DELETE')
        </form>
        <x-slot name="footer">
            <button type="button" class="btn btn-light" @click="$dispatch('close-modal', 'deleteClient')">Cancel</button>
            <x-ui.submit-button form="delete-client-form" variant="danger" icon="trash" label="Delete Client" saving-label="Deleting…" />
        </x-slot>
    </x-modal>

    {{-- Set or change the portal password directly — nothing is emailed. --}}
    <x-modal name="portalPassword"
             title="{{ $client->hasPortalAccount() ? 'Change portal password' : 'Set a portal password' }}"
             size="md"
             :open="$errors->has('password')"
             :dismissible="true">
        <form id="portal-password-form" method="POST" action="{{ route('clients.portal-password', $client) }}">
            @csrf
            <p class="text-muted">
                Stored securely and <strong>never emailed</strong>. Share it with {{ $client->name }} however you usually reach them.
            </p>
            <div class="mb-3">
                <label for="portal_password" class="form-label">New password</label>
                <input id="portal_password" name="password" type="password" required minlength="8"
                       autocomplete="new-password" placeholder="At least 8 characters"
                       class="form-control @error('password') is-invalid @enderror">
                <x-input-error :messages="$errors->get('password')" />
            </div>
            <div class="mb-0">
                <label for="portal_password_confirmation" class="form-label">Confirm password</label>
                <input id="portal_password_confirmation" name="password_confirmation" type="password" required
                       autocomplete="new-password" class="form-control">
            </div>
        </form>
        <x-slot name="footer">
            <button type="button" class="btn btn-light" @click="$dispatch('close-modal', 'portalPassword')">Cancel</button>
            <x-ui.submit-button form="portal-password-form" label="Save password" />
        </x-slot>
    </x-modal>

    <x-modal name="portalRevoke" title="Remove portal access" size="sm" variant="danger">
        <p class="fw-semibold text-danger mb-2">Remove portal access for {{ $client->name }}?</p>
        <p class="text-muted mb-0">
            Their password and any outstanding invite link stop working straight away.
            Invoices, projects and messages are untouched, and you can grant access again at any time.
        </p>
        <form id="portal-revoke-form" method="POST" action="{{ route('clients.portal-revoke', $client) }}">
            @csrf
        </form>
        <x-slot name="footer">
            <button type="button" class="btn btn-light" @click="$dispatch('close-modal', 'portalRevoke')">Cancel</button>
            <x-ui.submit-button form="portal-revoke-form" variant="danger" icon="close-circled" label="Remove access" saving-label="Removing…" />
        </x-slot>
    </x-modal>
</x-app-layout>
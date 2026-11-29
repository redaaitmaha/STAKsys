<x-app-layout>
    @section('title', $client->name)

    @php
        $projectCount = $client->projects()->count();
        $taskCount = $client->tasks()->count();
        $invoiceCount = $client->invoices()->count();
        $paymentCount = $client->invoices()->withCount('payments')->get()->sum('payments_count');
    @endphp

    <x-slot name="header">
        <x-ui.page-header :title="$client->name">
            <x-slot name="breadcrumbs">
                <x-ui.breadcrumbs :items="[
                    ['label' => 'Clients', 'url' => route('clients.index')],
                    ['label' => $client->name, 'url' => null],
                ]" />
            </x-slot>
            <x-slot name="actions">
                <form method="POST" action="{{ route('messages.start') }}">
                    @csrf
                    <input type="hidden" name="client_id" value="{{ $client->id }}">
                    <x-ui.button variant="secondary" type="submit" icon="envelope">Message</x-ui.button>
                </form>
                <x-ui.button icon="edit" x-on:click="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'editClient'}))">
                    Edit
                </x-ui.button>
            </x-slot>
        </x-ui.page-header>
    </x-slot>

    <x-ui.card>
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
    </x-ui.card>

    {{--
        Portal access — one place to see and change whether this client can
        sign in, with a shareable link for clients who never check email.
    --}}
    <x-ui.card title="Portal access">
        <x-slot name="actions">
            <span class="badge bg-{{ $client->portalStatusColor() }}-subtle text-{{ $client->portalStatusColor() }}">
                {{ $client->portalStatusLabel() }}
            </span>
        </x-slot>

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
                <x-ui.button icon="key" x-on:click="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'portalPassword'}))">
                    Set a password
                </x-ui.button>

                <form method="POST" action="{{ route('clients.portal-link', $client) }}">
                    @csrf
                    <x-ui.button variant="secondary" type="submit" icon="link">Create invite link</x-ui.button>
                </form>

                <form method="POST" action="{{ route('clients.invite', $client) }}">
                    @csrf
                    <x-ui.button variant="secondary" type="submit" icon="paper-plane" :disabled="blank($client->email)">
                        Email invitation
                    </x-ui.button>
                </form>
            @elseif ($client->portalStatus() === \App\Models\Client::PORTAL_INVITED)
                <x-ui.button icon="key" x-on:click="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'portalPassword'}))">
                    Set a password instead
                </x-ui.button>

                <form method="POST" action="{{ route('clients.invite', $client) }}">
                    @csrf
                    <x-ui.button variant="secondary" type="submit" icon="paper-plane" :disabled="blank($client->email)">
                        Email invitation again
                    </x-ui.button>
                </form>

                <x-ui.button variant="outline-danger" class="ms-md-auto" icon="close-circled"
                             x-on:click="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'portalRevoke'}))">
                    Cancel invite
                </x-ui.button>
            @else
                <x-ui.button icon="key" x-on:click="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'portalPassword'}))">
                    Change password
                </x-ui.button>

                <x-ui.button variant="outline-danger" class="ms-md-auto" icon="close-circled"
                             x-on:click="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'portalRevoke'}))">
                    Remove portal access
                </x-ui.button>
            @endif
        </div>
    </x-ui.card>

    <div class="row">
        <div class="col-lg-6">
            <x-ui.card title="Projects" flush>
                <x-slot name="actions">
                    <a href="{{ route('projects.index', ['client' => $client->slug, 'new' => 1]) }}" class="text-primary fs-12">+ New project</a>
                </x-slot>

                <x-ui.table>
                    <x-slot name="head">
                        <th>Name</th>
                        <th>Status</th>
                        <th class="text-end">Budget</th>
                    </x-slot>
                    <x-slot name="body">
                        @forelse ($client->projects as $project)
                            <tr>
                                <td><a href="{{ route('projects.show', $project) }}" class="text-body fw-medium">{{ $project->name }}</a></td>
                                <td><x-status-badge :status="$project->status" /></td>
                                <td class="text-end">{{ $project->budget !== null ? number_format($project->budget, 2) : '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3">
                                    <x-empty-state title="No projects yet" message="Create a project for this client to start tracking work." icon="icofont-briefcase" actionRoute="{{ route('projects.index', ['client' => $client->slug, 'new' => 1]) }}" actionLabel="+ New project" compact />
                                </td>
                            </tr>
                        @endforelse
                    </x-slot>
                </x-ui.table>
            </x-ui.card>
        </div>
        <div class="col-lg-6">
            <x-ui.card title="Invoices" flush>
                <x-slot name="actions">
                    <a href="{{ route('invoices.creator', ['client' => $client->slug]) }}" class="text-primary fs-12">+ New invoice</a>
                </x-slot>

                <x-ui.table>
                    <x-slot name="head">
                        <th>Number</th>
                        <th>Status</th>
                        <th class="text-end">Amount</th>
                    </x-slot>
                    <x-slot name="body">
                        @forelse ($client->invoices as $invoice)
                            @php $displayStatus = $invoice->displayStatus(); @endphp
                            <tr>
                                <td><a href="{{ route('invoices.show', $invoice) }}" class="text-body fw-medium">{{ $invoice->number }}</a></td>
                                <td><x-status-badge :status="$displayStatus" /></td>
                                <td class="text-end">{{ number_format($invoice->amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3">
                                    <x-empty-state title="No invoices yet" message="Bill this client for work delivered." icon="icofont-bill" actionRoute="{{ route('invoices.creator', ['client' => $client->slug]) }}" actionLabel="+ New invoice" compact />
                                </td>
                            </tr>
                        @endforelse
                    </x-slot>
                </x-ui.table>
            </x-ui.card>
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
                    <x-ui.field label="Name" name="name" required>
                        <input id="name" name="name" type="text" value="{{ old('name', $client->name) }}" required class="form-control @error('name') is-invalid @enderror">
                    </x-ui.field>
                </div>
                <div class="col-md-6">
                    <x-ui.field label="Email (optional)" name="email">
                        <input id="email" name="email" type="email" value="{{ old('email', $client->email) }}" class="form-control @error('email') is-invalid @enderror">
                    </x-ui.field>
                </div>
                <div class="col-md-6">
                    <x-ui.field label="Phone (optional)" name="phone">
                        <input id="phone" name="phone" type="text" value="{{ old('phone', $client->phone) }}" class="form-control @error('phone') is-invalid @enderror">
                    </x-ui.field>
                </div>
                <div class="col-md-6">
                    <x-ui.field label="Company (optional)" name="company">
                        <input id="company" name="company" type="text" value="{{ old('company', $client->company) }}" class="form-control @error('company') is-invalid @enderror">
                    </x-ui.field>
                </div>
                <div class="col-md-6">
                    <x-ui.field label="Tax ID / VAT Number (optional)" name="tax_id">
                        <input id="tax_id" name="tax_id" type="text" value="{{ old('tax_id', $client->tax_id) }}" class="form-control @error('tax_id') is-invalid @enderror" placeholder="e.g. ICE / VAT / IF number">
                    </x-ui.field>
                </div>
                <div class="col-12">
                    <x-ui.field label="Notes (optional)" name="notes">
                        <textarea id="notes" name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $client->notes) }}</textarea>
                    </x-ui.field>
                </div>
            </div>
        </form>
        <x-slot name="footer">
            <x-ui.button variant="outline-danger" class="me-auto" icon="trash"
                         x-on:click="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'deleteClient'}))">
                Delete
            </x-ui.button>
            <x-ui.button variant="secondary" x-on:click="$dispatch('close-modal', 'editClient')">Cancel</x-ui.button>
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
            <x-ui.button variant="secondary" x-on:click="$dispatch('close-modal', 'deleteClient')">Cancel</x-ui.button>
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
                <x-ui.field label="New password" name="password" id="portal_password" required>
                    <input id="portal_password" name="password" type="password" required minlength="8"
                           autocomplete="new-password" placeholder="At least 8 characters"
                           class="form-control @error('password') is-invalid @enderror">
                </x-ui.field>
            </div>
            <div class="mb-0">
                <x-ui.field label="Confirm password" name="password_confirmation" id="portal_password_confirmation" required>
                    <input id="portal_password_confirmation" name="password_confirmation" type="password" required
                           autocomplete="new-password" class="form-control">
                </x-ui.field>
            </div>
        </form>
        <x-slot name="footer">
            <x-ui.button variant="secondary" x-on:click="$dispatch('close-modal', 'portalPassword')">Cancel</x-ui.button>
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
            <x-ui.button variant="secondary" x-on:click="$dispatch('close-modal', 'portalRevoke')">Cancel</x-ui.button>
            <x-ui.submit-button form="portal-revoke-form" variant="danger" icon="close-circled" label="Remove access" saving-label="Removing…" />
        </x-slot>
    </x-modal>
</x-app-layout>

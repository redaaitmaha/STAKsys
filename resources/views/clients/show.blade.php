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
                <h4 class="mb-0 fw-semibold">{{ $client->name }}</h4>
            </div>
            <div class="d-flex gap-2">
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

    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title mb-0">Projects</h5>
                    <a href="{{ route('projects.create', ['client_id' => $client->id]) }}" class="text-primary fs-12">+ New project</a>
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
                                    <tr><td colspan="3" class="text-center text-muted py-4">No projects.</td></tr>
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
                    <a href="{{ route('invoices.create', ['client_id' => $client->id]) }}" class="text-primary fs-12">+ New invoice</a>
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
                                    <tr><td colspan="3" class="text-center text-muted py-4">No invoices.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <x-modal name="editClient" title="Edit Client" size="lg" :open="(bool) $errors->any()" :dismissible="true">
        <form id="edit-client-form" method="POST" action="{{ route('clients.update', $client) }}">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                    <input id="name" name="name" type="text" value="{{ old('name', $client->name) }}" required class="form-control @error('name') is-invalid @enderror">
                    <x-input-error :messages="$errors->get('name')" />
                </div>
                <div class="col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $client->email) }}" class="form-control @error('email') is-invalid @enderror">
                    <x-input-error :messages="$errors->get('email')" />
                </div>
                <div class="col-md-6">
                    <label for="phone" class="form-label">Phone</label>
                    <input id="phone" name="phone" type="text" value="{{ old('phone', $client->phone) }}" class="form-control @error('phone') is-invalid @enderror">
                    <x-input-error :messages="$errors->get('phone')" />
                </div>
                <div class="col-md-6">
                    <label for="company" class="form-label">Company</label>
                    <input id="company" name="company" type="text" value="{{ old('company', $client->company) }}" class="form-control @error('company') is-invalid @enderror">
                    <x-input-error :messages="$errors->get('company')" />
                </div>
                <div class="col-md-6">
                    <label for="tax_id" class="form-label">Tax ID / VAT Number</label>
                    <input id="tax_id" name="tax_id" type="text" value="{{ old('tax_id', $client->tax_id) }}" class="form-control @error('tax_id') is-invalid @enderror" placeholder="e.g. ICE / VAT / IF number">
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
            <button type="button" class="btn btn-outline-danger me-auto" onclick="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'deleteClient'}))"><i class="icofont-trash me-1"></i> Delete</button>
            <button type="button" class="btn btn-light" @click="$dispatch('close-modal', 'editClient')">Cancel</button>
            <button type="submit" form="edit-client-form" class="btn btn-primary"><i class="icofont-save me-1"></i> Update Client</button>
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
            <button type="submit" form="delete-client-form" class="btn btn-danger"><i class="icofont-trash me-1"></i> Delete Client</button>
        </x-slot>
    </x-modal>
</x-app-layout>
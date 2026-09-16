<x-app-layout>
    @section('title', 'Projects')

    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <h4 class="mb-0 fw-semibold">Projects</h4>
                <p class="text-muted mb-0">Work you're delivering.</p>
            </div>
            <div class="d-flex gap-2">
                <div class="dropdown">
                    <button type="button" class="btn btn-light border dropdown-toggle" data-bs-toggle="dropdown" role="button">
                        <i class="icofont-file-export me-1"></i> Export <span class="caret"></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('export.projects') }}"><i class="icofont-file-csv me-2"></i>Export CSV</a></li>
                    </ul>
                </div>
                <button type="button" class="btn btn-primary" onclick="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'createProject'}))">
                    <i class="icofont-plus me-1"></i> New Project
                </button>
            </div>
        </div>
    </x-slot>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body p-0">
                    <div class="p-3 border-bottom">
                        <form method="GET" action="{{ route('projects.index') }}" class="d-flex flex-wrap gap-2">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search projects..."
                                   class="form-control" style="max-width: 280px;">
                            <select name="status" class="form-select" style="max-width: 180px;">
                                <option value="">All statuses</option>
                                @foreach ($statuses as $status)
                                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-light" type="submit"><i class="icofont-filter"></i> Filter</button>
                        </form>
                    </div>

                    @if ($projects->isEmpty())
                        <div class="p-3">
                            <x-empty-state
                                title="No projects yet"
                                message="Create your first project to start tracking work."
                                icon="icofont-briefcase"
                                trigger="createProject"
                                actionLabel="+ New Project"
                            />
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Name</th>
                                        <th>Client</th>
                                        <th>Status</th>
                                        <th class="text-center">Open tasks</th>
                                        <th class="text-end">Budget</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($projects as $project)
                                        <tr>
                                            <td><a href="{{ route('projects.show', $project) }}" class="text-body fw-medium">{{ $project->name }}</a></td>
                                            <td>{{ $project->client->name }}</td>
                                            <td><x-status-badge :status="$project->status" /></td>
                                            <td class="text-center">{{ $project->open_tasks_count }}</td>
                                            <td class="text-end">{{ $project->budget !== null ? number_format($project->budget, 2) : '—' }}</td>
                                            <x-table-actions
                                                :viewRoute="route('projects.show', $project)"
                                                :editRoute="route('projects.edit', $project)"
                                                :deleteRoute="route('projects.destroy', $project)"
                                                :name="$project->name"
                                            />
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
                @if (! $projects->isEmpty())
                    <div class="card-footer bg-transparent">
                        {{ $projects->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <x-modal name="createProject" title="Create Project" size="lg" :open="(bool) $errors->any()" :dismissible="true">
        <form id="create-project-form" method="POST" action="{{ route('projects.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="client_id" class="form-label">Client <span class="text-danger">*</span></label>
                    <select id="client_id" name="client_id" required class="form-select @error('client_id') is-invalid @enderror">
                        <option value="">Select a client</option>
                        @foreach ($clients as $client)
                            <option value="{{ $client->id }}" @selected(old('client_id', request('client_id')) == $client->id)>{{ $client->name }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('client_id')" />
                </div>
                <div class="col-md-6">
                    <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                           class="form-control @error('name') is-invalid @enderror">
                    <x-input-error :messages="$errors->get('name')" />
                </div>
                <div class="col-12">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                    <x-input-error :messages="$errors->get('description')" />
                </div>
                <div class="col-md-6">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                        @foreach (['active', 'paused', 'completed', 'archived'] as $status)
                            <option value="{{ $status }}" @selected(old('status', 'active') === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('status')" />
                </div>
                <div class="col-md-6">
                    <label for="budget" class="form-label">Budget</label>
                    <input id="budget" name="budget" type="number" step="0.01" min="0" value="{{ old('budget') }}"
                           class="form-control @error('budget') is-invalid @enderror">
                    <x-input-error :messages="$errors->get('budget')" />
                </div>
                <div class="col-md-6">
                    <label for="starts_on" class="form-label">Starts on</label>
                    <input id="starts_on" name="starts_on" type="date" value="{{ old('starts_on') }}"
                           class="form-control @error('starts_on') is-invalid @enderror">
                    <x-input-error :messages="$errors->get('starts_on')" />
                </div>
                <div class="col-md-6">
                    <label for="ends_on" class="form-label">Ends on</label>
                    <input id="ends_on" name="ends_on" type="date" value="{{ old('ends_on') }}"
                           class="form-control @error('ends_on') is-invalid @enderror">
                    <x-input-error :messages="$errors->get('ends_on')" />
                </div>
            </div>
        </form>
        <x-slot name="footer">
            <button type="button" class="btn btn-light" @click="$dispatch('close-modal', 'createProject')">Cancel</button>
            <button type="submit" form="create-project-form" class="btn btn-primary"><i class="icofont-save me-1"></i> Save Project</button>
        </x-slot>
    </x-modal>
</x-app-layout>
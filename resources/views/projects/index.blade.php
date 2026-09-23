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
                            <button class="btn btn-light" type="submit"><i class="icofont-filter" aria-hidden="true"></i> Filter</button>
                        </form>
                    </div>

                    <div x-data="{ loading: true }" x-init="setTimeout(() => loading = false, 500)">
                        <div x-show="loading" class="p-3"><x-skeleton variant="table-row" count="6" /></div>
                        <div x-show="!loading" x-cloak>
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
                    </div>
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

            @include('projects.partials.form', ['clients' => $clients, 'project' => null, 'autofocus' => false])
        </form>
        <x-slot name="footer">
            <button type="button" class="btn btn-light border" @click="$dispatch('close-modal', 'createProject')">Cancel</button>
            <x-ui.submit-button form="create-project-form" label="Save Project" />
        </x-slot>
    </x-modal>
</x-app-layout>
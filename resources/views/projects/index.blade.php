<x-app-layout>
    @section('title', 'Projects')

    <x-slot name="header">
        <x-ui.page-header title="Projects" subtitle="Work you're delivering.">
            <x-slot name="actions">
                <div class="dropdown">
                    <x-ui.button variant="secondary" class="dropdown-toggle" data-bs-toggle="dropdown" role="button" aria-expanded="false">
                        <i class="icofont-external me-1" aria-hidden="true"></i> Export
                    </x-ui.button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="{{ route('export.projects') }}">
                                <i class="icofont-file-excel me-2" aria-hidden="true"></i>Export CSV
                            </a>
                        </li>
                    </ul>
                </div>

                <x-ui.button icon="plus" x-on:click="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'createProject'}))">
                    New Project
                </x-ui.button>
            </x-slot>
        </x-ui.page-header>
    </x-slot>

    <x-ui.card flush>
        <div class="p-3 border-bottom">
            <form method="GET" action="{{ route('projects.index') }}" class="d-flex flex-wrap gap-2">
                <label for="project-search" class="visually-hidden">Search projects</label>
                <input id="project-search" type="search" name="search" value="{{ request('search') }}"
                       placeholder="Search projects..." class="form-control" style="max-width: 280px;">
                <label for="project-status-filter" class="visually-hidden">Filter by status</label>
                <select id="project-status-filter" name="status" class="form-select" style="max-width: 180px;">
                    <option value="">All statuses</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
                <x-ui.button variant="secondary" type="submit" icon="filter">Filter</x-ui.button>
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
                    <x-ui.table>
                        <x-slot name="head">
                            <th>Name</th>
                            <th>Client</th>
                            <th>Status</th>
                            <th class="text-center">Open tasks</th>
                            <th class="text-end">Budget</th>
                            <th class="text-end">Actions</th>
                        </x-slot>
                        <x-slot name="body">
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
                        </x-slot>
                    </x-ui.table>
                @endif
            </div>
        </div>

        @if (! $projects->isEmpty())
            <x-slot name="footer">
                {{ $projects->links() }}
            </x-slot>
        @endif
    </x-ui.card>

    <x-modal name="createProject" title="Create Project" size="lg" :open="request()->boolean('new') || (bool) $errors->any()" :dismissible="true">
        <form id="create-project-form" method="POST" action="{{ route('projects.store') }}">
            @csrf

            @include('projects.partials.form', ['clients' => $clients, 'project' => null, 'autofocus' => false])
        </form>
        <x-slot name="footer">
            <x-ui.button variant="secondary" x-on:click="$dispatch('close-modal', 'createProject')">Cancel</x-ui.button>
            <x-ui.submit-button form="create-project-form" label="Save Project" />
        </x-slot>
    </x-modal>
</x-app-layout>

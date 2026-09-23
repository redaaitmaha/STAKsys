<x-app-layout>
    @section('title', $project->name)

    @php $taskCount = $project->tasks()->count(); @endphp

    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <x-ui.breadcrumbs :items="[
                    ['label' => 'Projects', 'url' => route('projects.index')],
                    ['label' => $project->name, 'url' => null],
                ]" />
                <h4 class="mb-0 fw-semibold">{{ $project->name }}</h4>
            </div>
            <div class="d-flex gap-2">
                <form method="POST" action="{{ route('messages.start') }}">
                    @csrf
                    <input type="hidden" name="project_id" value="{{ $project->id }}">
                    <button type="submit" class="btn btn-light border">
                        <i class="icofont-envelope me-1"></i> Message
                    </button>
                </form>
                <button type="button" class="btn btn-primary" onclick="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'editProject'}))">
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
                            <p class="text-muted mb-1 fs-13">Client</p>
                            <p class="fw-medium mb-0"><a href="{{ route('clients.show', $project->client) }}" class="text-body">{{ $project->client->name }}</a></p>
                        </div>
                        <div class="col-6 col-md-3">
                            <p class="text-muted mb-1 fs-13">Status</p>
                            <p class="fw-medium mb-0">{{ ucfirst($project->status) }}</p>
                        </div>
                        <div class="col-6 col-md-3">
                            <p class="text-muted mb-1 fs-13">Budget</p>
                            <p class="fw-medium mb-0">{{ $project->budget !== null ? number_format($project->budget, 2) : '—' }}</p>
                        </div>
                        <div class="col-6 col-md-3">
                            <p class="text-muted mb-1 fs-13">Dates</p>
                            <p class="fw-medium mb-0">{{ $project->starts_on?->format('Y-m-d') ?? '—' }} → {{ $project->ends_on?->format('Y-m-d') ?? '—' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if ($project->description)
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <p class="mb-0 text-muted">{{ $project->description }}</p>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title mb-0">Tasks</h5>
                    <a href="{{ route('tasks.create', ['project' => $project]) }}" class="text-primary fs-12">+ New task</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr><th>Title</th><th>Priority</th><th>Status</th><th>Due</th></tr>
                            </thead>
                            <tbody>
                                @forelse ($project->tasks as $task)
                                    <tr>
                                        <td><a href="{{ route('tasks.show', $task) }}" class="text-body fw-medium">{{ $task->title }}</a></td>
                                        <td><span class="badge text-bg-{{ $task->priority == 'high' ? 'danger' : ($task->priority == 'medium' ? 'warning' : 'success') }}-subtle text-{{ $task->priority == 'high' ? 'danger' : ($task->priority == 'medium' ? 'warning' : 'success') }}">{{ ucfirst($task->priority) }}</span></td>
                                        <td>{{ str_replace('_', ' ', $task->status) }}</td>
                                        <td>{{ $task->due_on?->format('Y-m-d') ?? '—' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4"><x-empty-state title="No tasks yet" message="Break this project down into tasks." icon="icofont-tasks" actionRoute="{{ route('tasks.create', ['project' => $project]) }}" actionLabel="+ New task" compact /></td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <x-modal name="editProject" title="Edit Project" size="lg" :open="(bool) $errors->any()" :dismissible="true">
        <form id="edit-project-form" method="POST" action="{{ route('projects.update', $project) }}">
            @csrf @method('PUT')

            @include('projects.partials.form', ['clients' => $clients, 'project' => $project, 'autofocus' => false])
        </form>
        <x-slot name="footer">
            <button type="button" class="btn btn-outline-danger me-auto" onclick="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'deleteProject'}))"><i class="icofont-trash me-1" aria-hidden="true"></i> Delete</button>
            <button type="button" class="btn btn-light border" @click="$dispatch('close-modal', 'editProject')">Cancel</button>
            <x-ui.submit-button form="edit-project-form" label="Update Project" />
        </x-slot>
    </x-modal>

    <x-modal name="deleteProject" title="Delete Project" size="sm" variant="danger">
        <p class="fw-semibold text-danger mb-2">Delete {{ $project->name }}?</p>
        <p class="text-muted mb-0">This action cannot be undone. Deleting this project will also delete {{ $taskCount }} task{{ $taskCount !== 1 ? 's' : '' }}. The client and its invoices are not affected.</p>
        <form id="delete-project-form" method="POST" action="{{ route('projects.destroy', $project) }}">
            @csrf @method('DELETE')
        </form>
        <x-slot name="footer">
            <button type="button" class="btn btn-light" @click="$dispatch('close-modal', 'deleteProject')">Cancel</button>
            <x-ui.submit-button form="delete-project-form" variant="danger" icon="trash" label="Delete Project" saving-label="Deleting…" />
        </x-slot>
    </x-modal>
</x-app-layout>
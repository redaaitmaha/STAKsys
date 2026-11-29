<x-app-layout>
    @section('title', $project->name)

    @php $taskCount = $project->tasks()->count(); @endphp

    <x-slot name="header">
        <x-ui.page-header :title="$project->name">
            <x-slot name="breadcrumbs">
                <x-ui.breadcrumbs :items="[
                    ['label' => 'Projects', 'url' => route('projects.index')],
                    ['label' => $project->name, 'url' => null],
                ]" />
            </x-slot>
            <x-slot name="actions">
                <form method="POST" action="{{ route('messages.start') }}">
                    @csrf
                    <input type="hidden" name="project_id" value="{{ $project->id }}">
                    <x-ui.button variant="secondary" type="submit" icon="envelope">Message</x-ui.button>
                </form>
                <x-ui.button icon="edit" x-on:click="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'editProject'}))">
                    Edit
                </x-ui.button>
            </x-slot>
        </x-ui.page-header>
    </x-slot>

    <x-ui.card>
        <div class="row g-4 text-center text-md-start">
            <div class="col-6 col-md-3">
                <p class="text-muted mb-1 fs-13">Client</p>
                <p class="fw-medium mb-0"><a href="{{ route('clients.show', $project->client) }}" class="text-body">{{ $project->client->name }}</a></p>
            </div>
            <div class="col-6 col-md-3">
                <p class="text-muted mb-1 fs-13">Status</p>
                <p class="fw-medium mb-0"><x-status-badge :status="$project->status" /></p>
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
    </x-ui.card>

    @if ($project->description)
        <x-ui.card>
            <p class="mb-0 text-muted">{{ $project->description }}</p>
        </x-ui.card>
    @endif

    <x-ui.card title="Tasks" flush>
        <x-slot name="actions">
            <a href="{{ route('tasks.index', ['project_id' => $project->id, 'new' => 1]) }}" class="text-primary fs-12">+ New task</a>
        </x-slot>

        <x-ui.table>
            <x-slot name="head">
                <th>Title</th>
                <th>Priority</th>
                <th>Status</th>
                <th>Due</th>
            </x-slot>
            <x-slot name="body">
                @forelse ($project->tasks as $task)
                    @php $priority = ['high' => 'danger', 'medium' => 'warning'][$task->priority] ?? 'success'; @endphp
                    <tr>
                        <td><a href="{{ route('tasks.show', $task) }}" class="text-body fw-medium">{{ $task->title }}</a></td>
                        <td><span class="badge bg-{{ $priority }}-subtle text-{{ $priority }}">{{ ucfirst($task->priority) }}</span></td>
                        <td>{{ str_replace('_', ' ', $task->status) }}</td>
                        <td>{{ $task->due_on?->format('Y-m-d') ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">
                            <x-empty-state title="No tasks yet" message="Break this project down into tasks." icon="icofont-tasks" actionRoute="{{ route('tasks.index', ['project_id' => $project->id, 'new' => 1]) }}" actionLabel="+ New task" compact />
                        </td>
                    </tr>
                @endforelse
            </x-slot>
        </x-ui.table>
    </x-ui.card>

    <x-modal name="editProject" title="Edit Project" size="lg" :open="(bool) $errors->any()" :dismissible="true">
        <form id="edit-project-form" method="POST" action="{{ route('projects.update', $project) }}">
            @csrf @method('PUT')

            @include('projects.partials.form', ['clients' => $clients, 'project' => $project, 'autofocus' => false])
        </form>
        <x-slot name="footer">
            <x-ui.button variant="outline-danger" class="me-auto" icon="trash"
                         x-on:click="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'deleteProject'}))">
                Delete
            </x-ui.button>
            <x-ui.button variant="secondary" x-on:click="$dispatch('close-modal', 'editProject')">Cancel</x-ui.button>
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
            <x-ui.button variant="secondary" x-on:click="$dispatch('close-modal', 'deleteProject')">Cancel</x-ui.button>
            <x-ui.submit-button form="delete-project-form" variant="danger" icon="trash" label="Delete Project" saving-label="Deleting…" />
        </x-slot>
    </x-modal>
</x-app-layout>

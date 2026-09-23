<x-app-layout>
    @section('title', $task->title)

    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <x-ui.breadcrumbs :items="[
                    ['label' => 'Projects', 'url' => route('projects.index')],
                    ['label' => $task->project->name, 'url' => route('projects.show', $task->project)],
                    ['label' => $task->title, 'url' => null],
                ]" />
                <h4 class="mb-0 fw-semibold">{{ $task->title }}</h4>
            </div>
            <button type="button" class="btn btn-primary" onclick="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'editTask'}))">
                <i class="icofont-edit me-1"></i> Edit
            </button>
        </div>
    </x-slot>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row g-4 text-center text-md-start">
                        <div class="col-6 col-md-3">
                            <p class="text-muted mb-1 fs-13">Project</p>
                            <p class="fw-medium mb-0"><a href="{{ route('projects.show', $task->project) }}" class="text-body">{{ $task->project->name }}</a></p>
                        </div>
                        <div class="col-6 col-md-3">
                            <p class="text-muted mb-1 fs-13">Client</p>
                            <p class="fw-medium mb-0"><a href="{{ route('clients.show', $task->project->client) }}" class="text-body">{{ $task->project->client->name }}</a></p>
                        </div>
                        <div class="col-6 col-md-3">
                            <p class="text-muted mb-1 fs-13">Status</p>
                            <p class="fw-medium mb-0">{{ ucfirst(str_replace('_', ' ', $task->status)) }}</p>
                        </div>
                        <div class="col-6 col-md-3">
                            <p class="text-muted mb-1 fs-13">Priority / Due</p>
                            <p class="fw-medium mb-0">{{ ucfirst($task->priority) }} · {{ $task->due_on?->format('Y-m-d') ?? '—' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if ($task->description)
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <p class="mb-0 text-muted">{{ $task->description }}</p>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <x-modal name="editTask" title="Edit Task" size="lg" :open="(bool) $errors->any()" :dismissible="true">
        <form id="edit-task-form" method="POST" action="{{ route('tasks.update', $task) }}">
            @csrf @method('PUT')
            @include('tasks.partials.form')
        </form>
        <x-slot name="footer">
            <form id="delete-task-form" method="POST" action="{{ route('tasks.destroy', $task) }}" class="me-auto d-inline">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-outline-danger"><i class="icofont-trash me-1"></i> Delete</button>
            </form>
            <button type="button" class="btn btn-light" @click="$dispatch('close-modal', 'editTask')">Cancel</button>
            <x-ui.submit-button form="edit-task-form" label="Update Task" />
        </x-slot>
    </x-modal>
</x-app-layout>
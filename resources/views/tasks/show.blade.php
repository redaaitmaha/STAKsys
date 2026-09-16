<x-app-layout>
    @section('title', $task->title)

    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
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
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="project_id" class="form-label">Project <span class="text-danger">*</span></label>
                    <select id="project_id" name="project_id" required class="form-select @error('project_id') is-invalid @enderror">
                        @foreach ($projects as $project)
                            <option value="{{ $project->id }}" @selected(old('project_id', $task->project_id) == $project->id)>{{ $project->name }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('project_id')" />
                </div>
                <div class="col-md-6">
                    <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                    <input id="title" name="title" type="text" value="{{ old('title', $task->title) }}" required class="form-control @error('title') is-invalid @enderror">
                    <x-input-error :messages="$errors->get('title')" />
                </div>
                <div class="col-12">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $task->description) }}</textarea>
                    <x-input-error :messages="$errors->get('description')" />
                </div>
                <div class="col-md-4">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                        @foreach (['open', 'in_progress', 'done'] as $status)
                            <option value="{{ $status }}" @selected(old('status', $task->status) === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('status')" />
                </div>
                <div class="col-md-4">
                    <label for="priority" class="form-label">Priority</label>
                    <select id="priority" name="priority" class="form-select @error('priority') is-invalid @enderror">
                        @foreach (['low', 'medium', 'high'] as $priority)
                            <option value="{{ $priority }}" @selected(old('priority', $task->priority) === $priority)>{{ ucfirst($priority) }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('priority')" />
                </div>
                <div class="col-md-4">
                    <label for="due_on" class="form-label">Due on</label>
                    <input id="due_on" name="due_on" type="date" value="{{ old('due_on', $task->due_on?->format('Y-m-d')) }}" class="form-control @error('due_on') is-invalid @enderror">
                    <x-input-error :messages="$errors->get('due_on')" />
                </div>
            </div>
        </form>
        <x-slot name="footer">
            <form id="delete-task-form" method="POST" action="{{ route('tasks.destroy', $task) }}" class="me-auto d-inline">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-outline-danger"><i class="icofont-trash me-1"></i> Delete</button>
            </form>
            <button type="button" class="btn btn-light" @click="$dispatch('close-modal', 'editTask')">Cancel</button>
            <button type="submit" form="edit-task-form" class="btn btn-primary"><i class="icofont-save me-1"></i> Update Task</button>
        </x-slot>
    </x-modal>
</x-app-layout>
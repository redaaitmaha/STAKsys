<x-app-layout>
    @section('title', 'Edit Task')

    <x-slot name="header">
        <h4 class="mb-0 fw-semibold">Edit Task</h4>
    </x-slot>

    <div class="container">
        <x-modal name="editTask" title="Edit Task" size="lg" :open="true" :dismissible="false">
            <form id="edit-task-form" method="POST" action="{{ route('tasks.update', $task) }}">
                @csrf
                @method('PUT')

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
                        <input id="title" name="title" type="text" value="{{ old('title', $task->title) }}" required autofocus
                               class="form-control @error('title') is-invalid @enderror">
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
                        <input id="due_on" name="due_on" type="date" value="{{ old('due_on', $task->due_on?->format('Y-m-d')) }}"
                               class="form-control @error('due_on') is-invalid @enderror">
                        <x-input-error :messages="$errors->get('due_on')" />
                    </div>
                </div>
            </form>

            <x-slot name="footer">
                <form id="delete-task-form" method="POST" action="{{ route('tasks.destroy', $task) }}" class="me-auto d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger">
                        <i class="icofont-trash me-1"></i> Delete
                    </button>
                </form>
                <a href="{{ route('tasks.show', $task) }}" class="btn btn-light">Cancel</a>
                <button type="submit" form="edit-task-form" class="btn btn-primary"><i class="icofont-save me-1"></i> Update Task</button>
            </x-slot>
        </x-modal>
    </div>
</x-app-layout>
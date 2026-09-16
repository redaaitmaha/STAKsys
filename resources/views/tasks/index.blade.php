<x-app-layout>
    @section('title', 'Tasks')

    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <h4 class="mb-0 fw-semibold">Tasks</h4>
                <p class="text-muted mb-0">Everything on your plate.</p>
            </div>
            <div class="d-flex gap-2">
                <div class="dropdown">
                    <button type="button" class="btn btn-light border dropdown-toggle" data-bs-toggle="dropdown" role="button">
                        <i class="icofont-file-export me-1"></i> Export <span class="caret"></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('export.tasks') }}"><i class="icofont-file-csv me-2"></i>Export CSV</a></li>
                    </ul>
                </div>
                <button type="button" class="btn btn-primary" onclick="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'createTask'}))">
                    <i class="icofont-plus me-1"></i> New Task
                </button>
            </div>
        </div>
    </x-slot>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body p-0">
                    <div class="p-3 border-bottom">
                        <form method="GET" action="{{ route('tasks.index') }}" class="d-flex flex-wrap gap-2">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search tasks..."
                                   class="form-control" style="max-width: 280px;">
                            <select name="status" class="form-select" style="max-width: 180px;">
                                <option value="">All statuses</option>
                                @foreach ($statuses as $status)
                                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                                @endforeach
                            </select>
                            <select name="project_id" class="form-select" style="max-width: 200px;">
                                <option value="">All projects</option>
                                @foreach ($projects as $project)
                                    <option value="{{ $project->id }}" @selected(request('project_id') == $project->id)>{{ $project->name }}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-light" type="submit"><i class="icofont-filter"></i> Filter</button>
                        </form>
                    </div>

                    @if ($tasks->isEmpty())
                        <div class="p-3">
                            <x-empty-state
                                title="No tasks yet"
                                message="Add your first task to start tracking what needs to get done."
                                icon="icofont-tasks"
                                trigger="createTask"
                                actionLabel="+ New Task"
                            />
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Title</th>
                                        <th>Project</th>
                                        <th>Priority</th>
                                        <th>Status</th>
                                        <th>Due</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($tasks as $task)
                                        <tr>
                                            <td><a href="{{ route('tasks.show', $task) }}" class="text-body fw-medium">{{ $task->title }}</a></td>
                                            <td><a href="{{ route('projects.show', $task->project) }}" class="text-body">{{ $task->project->name }}</a></td>
                                            <td><span class="badge text-bg-{{ $task->priority == 'high' ? 'danger' : ($task->priority == 'medium' ? 'warning' : 'success') }}-subtle text-{{ $task->priority == 'high' ? 'danger' : ($task->priority == 'medium' ? 'warning' : 'success') }}">{{ ucfirst($task->priority) }}</span></td>
                                            <td>{{ str_replace('_', ' ', $task->status) }}</td>
                                            <td>{{ $task->due_on?->format('Y-m-d') ?? '—' }}</td>
                                            <x-table-actions
                                                :viewRoute="route('tasks.show', $task)"
                                                :editRoute="route('tasks.edit', $task)"
                                                :deleteRoute="route('tasks.destroy', $task)"
                                                :name="$task->title"
                                            />
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
                @if (! $tasks->isEmpty())
                    <div class="card-footer bg-transparent">
                        {{ $tasks->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <x-modal name="createTask" title="Create Task" size="lg" :open="(bool) $errors->any()" :dismissible="true">
        <form id="create-task-form" method="POST" action="{{ route('tasks.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="project_id" class="form-label">Project <span class="text-danger">*</span></label>
                    <select id="project_id" name="project_id" required class="form-select @error('project_id') is-invalid @enderror">
                        <option value="">Select a project</option>
                        @foreach ($projects as $project)
                            <option value="{{ $project->id }}" @selected(old('project_id', request('project_id')) == $project->id)>{{ $project->name }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('project_id')" />
                </div>
                <div class="col-md-6">
                    <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                    <input id="title" name="title" type="text" value="{{ old('title') }}" required autofocus
                           class="form-control @error('title') is-invalid @enderror">
                    <x-input-error :messages="$errors->get('title')" />
                </div>
                <div class="col-12">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                    <x-input-error :messages="$errors->get('description')" />
                </div>
                <div class="col-md-4">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                        @foreach (['open', 'in_progress', 'done'] as $status)
                            <option value="{{ $status }}" @selected(old('status', 'open') === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('status')" />
                </div>
                <div class="col-md-4">
                    <label for="priority" class="form-label">Priority</label>
                    <select id="priority" name="priority" class="form-select @error('priority') is-invalid @enderror">
                        @foreach (['low', 'medium', 'high'] as $priority)
                            <option value="{{ $priority }}" @selected(old('priority', 'medium') === $priority)>{{ ucfirst($priority) }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('priority')" />
                </div>
                <div class="col-md-4">
                    <label for="due_on" class="form-label">Due on</label>
                    <input id="due_on" name="due_on" type="date" value="{{ old('due_on') }}"
                           class="form-control @error('due_on') is-invalid @enderror">
                    <x-input-error :messages="$errors->get('due_on')" />
                </div>
            </div>
        </form>
        <x-slot name="footer">
            <button type="button" class="btn btn-light" @click="$dispatch('close-modal', 'createTask')">Cancel</button>
            <button type="submit" form="create-task-form" class="btn btn-primary"><i class="icofont-save me-1"></i> Save Task</button>
        </x-slot>
    </x-modal>
</x-app-layout>
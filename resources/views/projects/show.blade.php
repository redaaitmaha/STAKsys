<x-app-layout>
    @section('title', $project->name)

    @php $taskCount = $project->tasks()->count(); @endphp

    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <h4 class="mb-0 fw-semibold">{{ $project->name }}</h4>
            </div>
            <button type="button" class="btn btn-primary" onclick="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'editProject'}))">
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
                    <a href="{{ route('tasks.create', ['project_id' => $project->id]) }}" class="text-primary fs-12">+ New task</a>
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
                                    <tr><td colspan="4" class="text-center text-muted py-4">No tasks.</td></tr>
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
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="client_id" class="form-label">Client <span class="text-danger">*</span></label>
                    <select id="client_id" name="client_id" required class="form-select @error('client_id') is-invalid @enderror">
                        @foreach ($clients as $client)
                            <option value="{{ $client->id }}" @selected(old('client_id', $project->client_id) == $client->id)>{{ $client->name }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('client_id')" />
                </div>
                <div class="col-md-6">
                    <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                    <input id="name" name="name" type="text" value="{{ old('name', $project->name) }}" required class="form-control @error('name') is-invalid @enderror">
                    <x-input-error :messages="$errors->get('name')" />
                </div>
                <div class="col-12">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $project->description) }}</textarea>
                    <x-input-error :messages="$errors->get('description')" />
                </div>
                <div class="col-md-6">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                        @foreach (['active', 'paused', 'completed', 'archived'] as $status)
                            <option value="{{ $status }}" @selected(old('status', $project->status) === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('status')" />
                </div>
                <div class="col-md-6">
                    <label for="budget" class="form-label">Budget</label>
                    <input id="budget" name="budget" type="number" step="0.01" min="0" value="{{ old('budget', $project->budget) }}" class="form-control @error('budget') is-invalid @enderror">
                    <x-input-error :messages="$errors->get('budget')" />
                </div>
                <div class="col-md-6">
                    <label for="starts_on" class="form-label">Starts on</label>
                    <input id="starts_on" name="starts_on" type="date" value="{{ old('starts_on', $project->starts_on?->format('Y-m-d')) }}" class="form-control @error('starts_on') is-invalid @enderror">
                    <x-input-error :messages="$errors->get('starts_on')" />
                </div>
                <div class="col-md-6">
                    <label for="ends_on" class="form-label">Ends on</label>
                    <input id="ends_on" name="ends_on" type="date" value="{{ old('ends_on', $project->ends_on?->format('Y-m-d')) }}" class="form-control @error('ends_on') is-invalid @enderror">
                    <x-input-error :messages="$errors->get('ends_on')" />
                </div>
            </div>
        </form>
        <x-slot name="footer">
            <button type="button" class="btn btn-outline-danger me-auto" onclick="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'deleteProject'}))"><i class="icofont-trash me-1"></i> Delete</button>
            <button type="button" class="btn btn-light" @click="$dispatch('close-modal', 'editProject')">Cancel</button>
            <button type="submit" form="edit-project-form" class="btn btn-primary"><i class="icofont-save me-1"></i> Update Project</button>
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
            <button type="submit" form="delete-project-form" class="btn btn-danger"><i class="icofont-trash me-1"></i> Delete Project</button>
        </x-slot>
    </x-modal>
</x-app-layout>
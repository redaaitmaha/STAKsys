<x-app-layout>
    @section('title', 'Edit Project')

    <x-slot name="header">
        <h4 class="mb-0 fw-semibold">Edit Project</h4>
    </x-slot>

    <div class="container">
        @php
            $taskCount = $project->tasks()->count();
        @endphp

        <x-modal name="editProject" title="Edit Project" size="lg" :open="true" :dismissible="false">
            <form id="edit-project-form" method="POST" action="{{ route('projects.update', $project) }}">
                @csrf
                @method('PUT')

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
                        <input id="name" name="name" type="text" value="{{ old('name', $project->name) }}" required autofocus
                               class="form-control @error('name') is-invalid @enderror">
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
                        <input id="budget" name="budget" type="number" step="0.01" min="0" value="{{ old('budget', $project->budget) }}"
                               class="form-control @error('budget') is-invalid @enderror">
                        <x-input-error :messages="$errors->get('budget')" />
                    </div>
                    <div class="col-md-6">
                        <label for="starts_on" class="form-label">Starts on</label>
                        <input id="starts_on" name="starts_on" type="date" value="{{ old('starts_on', $project->starts_on?->format('Y-m-d')) }}"
                               class="form-control @error('starts_on') is-invalid @enderror">
                        <x-input-error :messages="$errors->get('starts_on')" />
                    </div>
                    <div class="col-md-6">
                        <label for="ends_on" class="form-label">Ends on</label>
                        <input id="ends_on" name="ends_on" type="date" value="{{ old('ends_on', $project->ends_on?->format('Y-m-d')) }}"
                               class="form-control @error('ends_on') is-invalid @enderror">
                        <x-input-error :messages="$errors->get('ends_on')" />
                    </div>
                </div>
            </form>

            <x-slot name="footer">
                <button type="button" class="btn btn-outline-danger me-auto" onclick="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'deleteProject'}))">
                    <i class="icofont-trash me-1"></i> Delete
                </button>
                <a href="{{ route('projects.show', $project) }}" class="btn btn-light">Cancel</a>
                <button type="submit" form="edit-project-form" class="btn btn-primary"><i class="icofont-save me-1"></i> Update Project</button>
            </x-slot>
        </x-modal>

        <x-modal name="deleteProject" title="Delete Project" size="sm" variant="danger">
            <p class="fw-semibold text-danger mb-2">Delete {{ $project->name }}?</p>
            <p class="text-muted mb-0">
                This action cannot be undone. Deleting this project will also delete
                {{ $taskCount }} task{{ $taskCount !== 1 ? 's' : '' }}. The client and its invoices are not affected.
            </p>

            <form id="delete-project-form" method="POST" action="{{ route('projects.destroy', $project) }}">
                @csrf
                @method('DELETE')
            </form>

            <x-slot name="footer">
                <button type="button" class="btn btn-light" @click="$dispatch('close-modal', 'deleteProject')">Cancel</button>
                <button type="submit" form="delete-project-form" class="btn btn-danger"><i class="icofont-trash me-1"></i> Delete Project</button>
            </x-slot>
        </x-modal>
    </div>
</x-app-layout>
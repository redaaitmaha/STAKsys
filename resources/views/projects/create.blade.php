<x-app-layout>
    @section('title', 'Create Project')

    <x-slot name="header">
        <h4 class="mb-0 fw-semibold">Create Project</h4>
    </x-slot>

    <div class="container">
        <x-modal name="createProject" title="Create Project" size="lg" :open="true" :dismissible="false">
            <form id="create-project-form" method="POST" action="{{ route('projects.store') }}">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="client_id" class="form-label">Client <span class="text-danger">*</span></label>
                        <select id="client_id" name="client_id" required class="form-select @error('client_id') is-invalid @enderror">
                            <option value="">Select a client</option>
                            @foreach ($clients as $client)
                                <option value="{{ $client->id }}" @selected(old('client_id', request('client_id')) == $client->id)>{{ $client->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('client_id')" />
                    </div>
                    <div class="col-md-6">
                        <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                               class="form-control @error('name') is-invalid @enderror">
                        <x-input-error :messages="$errors->get('name')" />
                    </div>
                    <div class="col-12">
                        <label for="description" class="form-label">Description</label>
                        <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                        <x-input-error :messages="$errors->get('description')" />
                    </div>
                    <div class="col-md-6">
                        <label for="status" class="form-label">Status</label>
                        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                            @foreach (['active', 'paused', 'completed', 'archived'] as $status)
                                <option value="{{ $status }}" @selected(old('status', 'active') === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('status')" />
                    </div>
                    <div class="col-md-6">
                        <label for="budget" class="form-label">Budget</label>
                        <input id="budget" name="budget" type="number" step="0.01" min="0" value="{{ old('budget') }}"
                               class="form-control @error('budget') is-invalid @enderror">
                        <x-input-error :messages="$errors->get('budget')" />
                    </div>
                    <div class="col-md-6">
                        <label for="starts_on" class="form-label">Starts on</label>
                        <input id="starts_on" name="starts_on" type="date" value="{{ old('starts_on') }}"
                               class="form-control @error('starts_on') is-invalid @enderror">
                        <x-input-error :messages="$errors->get('starts_on')" />
                    </div>
                    <div class="col-md-6">
                        <label for="ends_on" class="form-label">Ends on</label>
                        <input id="ends_on" name="ends_on" type="date" value="{{ old('ends_on') }}"
                               class="form-control @error('ends_on') is-invalid @enderror">
                        <x-input-error :messages="$errors->get('ends_on')" />
                    </div>
                </div>
            </form>

            <x-slot name="footer">
                <a href="{{ route('projects.index') }}" class="btn btn-light">Cancel</a>
                <button type="submit" form="create-project-form" class="btn btn-primary"><i class="icofont-save me-1"></i> Save Project</button>
            </x-slot>
        </x-modal>
    </div>
</x-app-layout>
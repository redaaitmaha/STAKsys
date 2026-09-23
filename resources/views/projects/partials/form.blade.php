@php
    // Included (not a component) from the create/edit pages and the index and
    // show modals, so the three variables are simply normalised here.
    $clients ??= [];
    $project ??= null;
    $autofocus ??= false;

    // The "+ New project" links on a client page pass the client's route key
    // (?client=slug) rather than an internal id.
    $hint = request('client');
    $selectedClient = old('client_id') ?? $project?->client_id ?? ($hint ? $clients->firstWhere('slug', $hint)?->id : null);

    $statuses = [
        'active' => 'Active',
        'paused' => 'Paused',
        'completed' => 'Completed',
        'archived' => 'Archived',
    ];
@endphp

{{-- Primary pair: the two answers that define the project. --}}
<div class="row g-3">
    <div class="col-md-6">
        <label for="client_id" class="form-label">Client</label>
        <x-ui.combobox
            name="client_id"
            :options="$clients"
            :selected="$selectedClient"
            placeholder="Select a client"
            :create-url="route('clients.create')"
            create-label="Create new client"
        />
        <x-input-error :messages="$errors->get('client_id')" />
    </div>

    <div class="col-md-6">
        <label for="name" class="form-label">Name</label>
        <input
            id="name"
            name="name"
            type="text"
            value="{{ old('name', $project?->name) }}"
            class="form-control @error('name') is-invalid @enderror"
            @if ($autofocus) autofocus @endif
        >
        <x-input-error :messages="$errors->get('name')" />
    </div>

    <div class="col-12">
        <label for="description" class="form-label">Description (optional)</label>
        <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $project?->description) }}</textarea>
        <x-input-error :messages="$errors->get('description')" />
    </div>
</div>

{{-- Secondary details: visually grouped so they read as configuration
     rather than part of the primary pair above. --}}
<div class="stak-form-section">
    <p class="stak-form-section__title">Details</p>

    <div class="row g-3">
        {{-- Status gets the full width: its four labels are the longest
             vocabulary in the app and a segmented control needs the room. --}}
        <div class="col-12">
            <label id="status-label" class="form-label">Status</label>
            <x-ui.pill-select
                name="status"
                :options="$statuses"
                :selected="$project?->status ?? 'active'"
                aria-label="Project status"
            />
            <x-input-error :messages="$errors->get('status')" />
        </div>

        <div class="col-md-4">
            <label for="budget" class="form-label">Budget</label>
            <x-ui.currency-input
                name="budget"
                :value="$project?->budget"
                :symbol="auth()->user()?->currencyCode()"
                placeholder="0.00"
            />
            <x-input-error :messages="$errors->get('budget')" />
        </div>

        <div class="col-md-4">
            <label for="starts_on" class="form-label">Starts on</label>
            <x-ui.date-picker
                name="starts_on"
                :value="$project?->starts_on"
                placeholder="Select date"
            />
            <x-input-error :messages="$errors->get('starts_on')" />
        </div>

        <div class="col-md-4">
            <label for="ends_on" class="form-label">Ends on</label>
            <x-ui.date-picker
                name="ends_on"
                :value="$project?->ends_on"
                placeholder="Select date"
            />
            <x-input-error :messages="$errors->get('ends_on')" />
        </div>
    </div>
</div>

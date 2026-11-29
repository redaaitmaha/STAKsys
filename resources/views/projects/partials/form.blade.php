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
        <x-ui.field label="Client" name="client_id" required>
            <x-ui.combobox
                name="client_id"
                :options="$clients"
                :selected="$selectedClient"
                placeholder="Select a client"
                :create-url="route('clients.index', ['new' => 1])"
                create-label="Create new client"
            />
        </x-ui.field>
    </div>

    <div class="col-md-6">
        <x-ui.field label="Name" name="name" required>
            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name', $project?->name) }}"
                class="form-control @error('name') is-invalid @enderror"
                @if ($autofocus) autofocus @endif
            >
        </x-ui.field>
    </div>

    <div class="col-12">
        <x-ui.field label="Description (optional)" name="description">
            <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $project?->description) }}</textarea>
        </x-ui.field>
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
            <x-ui.field label="Status" name="status">
                <x-ui.pill-select
                    id="status"
                    name="status"
                    :options="$statuses"
                    :selected="$project?->status ?? 'active'"
                    aria-label="Project status"
                />
            </x-ui.field>
        </div>

        <div class="col-md-4">
            <x-ui.field label="Budget" name="budget">
                <x-ui.currency-input
                    name="budget"
                    :value="$project?->budget"
                    :symbol="auth()->user()?->currencyCode()"
                    placeholder="0.00"
                />
            </x-ui.field>
        </div>

        <div class="col-md-4">
            <x-ui.field label="Starts on" name="starts_on">
                <x-ui.date-picker
                    name="starts_on"
                    :value="$project?->starts_on"
                    placeholder="Select date"
                />
            </x-ui.field>
        </div>

        <div class="col-md-4">
            <x-ui.field label="Ends on" name="ends_on">
                <x-ui.date-picker
                    name="ends_on"
                    :value="$project?->ends_on"
                    placeholder="Select date"
                />
            </x-ui.field>
        </div>
    </div>
</div>

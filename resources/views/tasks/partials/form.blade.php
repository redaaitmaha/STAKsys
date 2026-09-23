{{-- Task fields shared by tasks/create, tasks/edit, the index create-modal
     and the show edit-modal. Expects: ?Task $task, $projects. The old()
     fallbacks collapse the create (request hint) and edit ($task) defaults
     into one expression, so every call site renders identically. --}}
@php
    $task ??= null;
    $projects ??= collect();
    $autofocus ??= false;
    // Pre-fills the due date when there is no task yet — the calendar passes
    // the day the user clicked, so quick-create lands on the right date.
    $dueDefault ??= null;
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label for="project_id" class="form-label">Project</label>
        <x-ui.combobox
            name="project_id"
            :options="$projects"
            :selected="old('project_id', $task?->project_id ?? request('project_id'))"
            placeholder="Select a project"
            required
        />
        <x-input-error :messages="$errors->get('project_id')" />
    </div>
    <div class="col-md-6">
        <label for="title" class="form-label">Title</label>
        <input id="title" name="title" type="text" value="{{ old('title', $task?->title) }}" required @if ($autofocus) autofocus @endif
               class="form-control @error('title') is-invalid @enderror">
        <x-input-error :messages="$errors->get('title')" />
    </div>
    <div class="col-12">
        <label for="description" class="form-label">Description (optional)</label>
        <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $task?->description) }}</textarea>
        <x-input-error :messages="$errors->get('description')" />
    </div>
</div>

{{-- Secondary details, grouped the same way as the project and invoice forms
     so every create/edit modal reads the same. --}}
<div class="stak-form-section">
    <p class="stak-form-section__title">Details</p>

    <div class="row g-3">
        {{-- "In progress" is the longest label in the app; the segmented
             control gets the row to itself. --}}
        <div class="col-12">
            <label id="status-label" class="form-label">Status</label>
            <x-ui.pill-select
                name="status"
                :options="['open' => 'Open', 'in_progress' => 'In progress', 'done' => 'Done']"
                :selected="old('status', $task->status ?? 'open')"
                aria-label="Task status"
            />
            <x-input-error :messages="$errors->get('status')" />
        </div>

        <div class="col-md-6">
            <label id="priority-label" class="form-label">Priority</label>
            <x-ui.pill-select
                name="priority"
                :options="['low', 'medium', 'high']"
                :selected="old('priority', $task->priority ?? 'medium')"
                :tones="['low' => 'info', 'medium' => 'warning', 'high' => 'danger']"
                aria-label="Task priority"
            />
            <x-input-error :messages="$errors->get('priority')" />
        </div>

        <div class="col-md-6">
            <label for="due_on" class="form-label">Due on (optional)</label>
            <x-ui.date-picker name="due_on" :value="old('due_on', $task?->due_on?->format('Y-m-d') ?? $dueDefault)" placeholder="Select date" />
            <x-input-error :messages="$errors->get('due_on')" />
        </div>
    </div>
</div>

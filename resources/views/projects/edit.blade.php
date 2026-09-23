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

                @include('projects.partials.form', ['clients' => $clients, 'project' => $project, 'autofocus' => true])
            </form>

            <x-slot name="footer">
                <button type="button" class="btn btn-outline-danger me-auto" onclick="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'deleteProject'}))">
                    <i class="icofont-trash me-1" aria-hidden="true"></i> Delete
                </button>
                <a href="{{ route('projects.show', $project) }}" class="btn btn-light border">Cancel</a>
                <x-ui.submit-button form="edit-project-form" label="Update Project" />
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
                <button type="button" class="btn btn-light border" @click="$dispatch('close-modal', 'deleteProject')">Cancel</button>
                <x-ui.submit-button
                    form="delete-project-form"
                    variant="danger"
                    icon="trash"
                    label="Delete Project"
                    saving-label="Deleting…"
                />
            </x-slot>
        </x-modal>
    </div>
</x-app-layout>

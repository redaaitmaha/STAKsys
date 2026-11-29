<x-app-layout>
    @section('title', 'Edit Project')

    @php $taskCount = $project->tasks()->count(); @endphp

    <x-slot name="header">
        <x-ui.page-header :title="'Edit ' . $project->name">
            <x-slot name="breadcrumbs">
                <x-ui.breadcrumbs :items="[
                    ['label' => 'Projects', 'url' => route('projects.index')],
                    ['label' => $project->name, 'url' => route('projects.show', $project)],
                    ['label' => 'Edit', 'url' => null],
                ]" />
            </x-slot>
            <x-slot name="actions">
                <x-ui.button variant="secondary" :href="route('projects.show', $project)" icon="eye">View project</x-ui.button>
            </x-slot>
        </x-ui.page-header>
    </x-slot>

    <div class="container">
        <x-ui.card>
            <form id="edit-project-form" method="POST" action="{{ route('projects.update', $project) }}">
                @csrf
                @method('PUT')

                @include('projects.partials.form', ['clients' => $clients, 'project' => $project, 'autofocus' => true])

                <div class="d-flex justify-content-between align-items-center gap-2 mt-4 pt-3 border-top">
                    <x-ui.button variant="outline-danger" icon="trash" x-on:click="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'deleteProject'}))">
                        Delete
                    </x-ui.button>
                    <div class="d-flex gap-2">
                        <x-ui.button variant="secondary" :href="route('projects.show', $project)">Cancel</x-ui.button>
                        <x-ui.submit-button form="edit-project-form" label="Update Project" />
                    </div>
                </div>
            </form>
        </x-ui.card>
    </div>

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
            <x-ui.button variant="secondary" x-on:click="$dispatch('close-modal', 'deleteProject')">Cancel</x-ui.button>
            <x-ui.submit-button
                form="delete-project-form"
                variant="danger"
                icon="trash"
                label="Delete Project"
                saving-label="Deleting…"
            />
        </x-slot>
    </x-modal>
</x-app-layout>

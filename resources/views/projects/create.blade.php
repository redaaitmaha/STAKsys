<x-app-layout>
    @section('title', 'Create Project')

    <x-slot name="header">
        <h4 class="mb-0 fw-semibold">Create Project</h4>
    </x-slot>

    <div class="container">
        <x-modal name="createProject" title="Create Project" size="lg" :open="true" :dismissible="false">
            <form id="create-project-form" method="POST" action="{{ route('projects.store') }}">
                @csrf

                @include('projects.partials.form', ['clients' => $clients, 'project' => null, 'autofocus' => true])
            </form>

            <x-slot name="footer">
                <a href="{{ route('projects.index') }}" class="btn btn-light border">Cancel</a>
                <x-ui.submit-button form="create-project-form" label="Save Project" />
            </x-slot>
        </x-modal>
    </div>
</x-app-layout>

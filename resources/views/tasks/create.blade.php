<x-app-layout>
    @section('title', 'Create Task')

    <x-slot name="header">
        <h4 class="mb-0 fw-semibold">Create Task</h4>
    </x-slot>

    <div class="container">
        <x-modal name="createTask" title="Create Task" size="lg" :open="true" :dismissible="false">
            <form id="create-task-form" method="POST" action="{{ route('tasks.store') }}">
                @csrf

                @include('tasks.partials.form', ['autofocus' => true])
            </form>

            <x-slot name="footer">
                <a href="{{ route('tasks.index') }}" class="btn btn-light">Cancel</a>
                <x-ui.submit-button form="create-task-form" label="Save Task" />
            </x-slot>
        </x-modal>
    </div>
</x-app-layout>

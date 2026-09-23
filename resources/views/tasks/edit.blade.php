<x-app-layout>
    @section('title', 'Edit Task')

    <x-slot name="header">
        <h4 class="mb-0 fw-semibold">Edit Task</h4>
    </x-slot>

    <div class="container">
        <x-modal name="editTask" title="Edit Task" size="lg" :open="true" :dismissible="false">
            <form id="edit-task-form" method="POST" action="{{ route('tasks.update', $task) }}">
                @csrf
                @method('PUT')

                @include('tasks.partials.form')
            </form>

            <x-slot name="footer">
                <form id="delete-task-form" method="POST" action="{{ route('tasks.destroy', $task) }}" class="me-auto d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger">
                        <i class="icofont-trash me-1"></i> Delete
                    </button>
                </form>
                <a href="{{ route('tasks.show', $task) }}" class="btn btn-light">Cancel</a>
                <x-ui.submit-button form="edit-task-form" label="Update Task" />
            </x-slot>
        </x-modal>
    </div>
</x-app-layout>

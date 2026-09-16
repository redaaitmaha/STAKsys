<p class="text-muted mb-3">
    {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
</p>

<button type="button" class="btn btn-outline-danger" onclick="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'confirm-user-deletion'}))">
    <i class="icofont-trash me-1"></i> Delete Account
</button>

<x-modal name="confirm-user-deletion" title="Delete Account" size="sm" variant="danger" :open="(bool) $errors->userDeletion->isNotEmpty()">
    <p class="fw-semibold text-danger mb-2">Are you sure you want to delete your account?</p>
    <p class="text-muted mb-0">
        Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm.
    </p>

    <form id="delete-account-form" method="post" action="{{ route('profile.destroy') }}" class="mt-3">
        @csrf
        @method('delete')
        <label for="password" class="form-label sr-only">{{ __('Password') }}</label>
        <input id="password" name="password" type="password" class="form-control" placeholder="{{ __('Password') }}">
        <x-input-error :messages="$errors->userDeletion->get('password')" />
    </form>

    <x-slot name="footer">
        <button type="button" class="btn btn-light" @click="$dispatch('close-modal', 'confirm-user-deletion')">Cancel</button>
        <button type="submit" form="delete-account-form" class="btn btn-danger"><i class="icofont-trash me-1"></i> Delete Account</button>
    </x-slot>
</x-modal>
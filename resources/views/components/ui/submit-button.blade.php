@props([
    'form',
    'label' => 'Save',
    'savingLabel' => 'Saving…',
    'icon' => 'save',
    'variant' => 'primary',
])

{{--
    Submit button for a modal footer. It owns its own in-flight state, keyed
    to the form it submits, so no page needs to wire anything up: on submit
    the icon swaps for a spinner, the label changes and the button disables
    until the response navigates away.
--}}
<button
    type="submit"
    form="{{ $form }}"
    {{ $attributes->class(['btn', "btn-{$variant}", 'stak-submit']) }}
    x-data="{ saving: false }"
    @submit.window="if ($event.target.id === '{{ $form }}') saving = true"
    :disabled="saving"
    :aria-busy="saving ? 'true' : 'false'"
>
    <span class="spinner-border spinner-border-sm me-1" x-show="saving" x-cloak aria-hidden="true"></span>
    <i class="icofont-{{ $icon }} me-1" x-show="! saving" aria-hidden="true"></i>
    <span x-show="! saving">{{ $label }}</span>
    <span x-show="saving" x-cloak>{{ $savingLabel }}</span>
</button>

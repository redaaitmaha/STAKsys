@props([
    'label' => null,
    'name' => null,     // used for the `for` attribute and to auto-resolve errors
    'error' => null,    // string or array; falls back to $errors->get($name)
    'help' => null,
    'required' => false,
    'id' => null,
])

@php
    $fieldId = $id ?? $name;
    $messages = collect(match (true) {
        is_array($error) => $error,
        $error !== null => [$error],
        $name !== null && $errors->has($name) => $errors->get($name),
        default => [],
    })->filter()->values();
@endphp

@if ($label)
    <label for="{{ $fieldId }}" class="form-label">
        {{ $label }}
        @if ($required)
            <span class="text-danger" aria-hidden="true">*</span>
            <span class="visually-hidden">(required)</span>
        @endif
    </label>
@endif

{{ $slot }}

@if ($help)
    <p class="text-muted fs-12 mb-0 mt-1">{{ $help }}</p>
@endif

@if ($messages->isNotEmpty())
    <x-input-error :messages="$messages->all()" />
@endif

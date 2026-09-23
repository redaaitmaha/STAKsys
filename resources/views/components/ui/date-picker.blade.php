@props([
    'name',
    'value' => null,
    'placeholder' => 'Select date',
    'min' => null,
    'max' => null,
    'id' => null,
    'altFormat' => 'M j, Y',
    'invalid' => null,
])

@php
    $format = fn ($date) => $date instanceof \Carbon\CarbonInterface ? $date->format('Y-m-d') : ($date === null ? null : (string) $date);

    $fieldId = $id ?? $name;
    $raw = old($name, $value);
    $current = $raw instanceof \Carbon\CarbonInterface ? $raw->format('Y-m-d') : ($raw === null ? '' : (string) $raw);
    $isInvalid = $invalid ?? $errors->has($name);
@endphp

{{--
    Flatpickr renders its own visible field (altInput) and keeps this input,
    now hidden, holding the Y-m-d value under the original name — the exact
    payload the native <input type="date"> used to send.
--}}
<div
    class="stak-date"
    {{ $attributes }}
    x-data="stakDatePicker({
        value: @js($current),
        altFormat: @js($altFormat),
        min: @js($format($min)),
        max: @js($format($max)),
        inputId: @js($fieldId),
        invalid: {{ $isInvalid ? 'true' : 'false' }},
    })"
>
    <input
        x-ref="input"
        id="{{ $fieldId }}"
        name="{{ $name }}"
        type="text"
        value="{{ $current }}"
        placeholder="{{ $placeholder }}"
        autocomplete="off"
        class="form-control stak-date__input{{ $isInvalid ? ' is-invalid' : '' }}"
    >

    <button type="button" class="stak-date__toggle" tabindex="-1" aria-label="Open calendar" @click="toggle()">
        <i class="icofont-calendar" aria-hidden="true"></i>
    </button>
</div>

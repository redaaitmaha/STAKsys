@props([
    'name',
    'value' => null,
    'symbol' => null,
    'placeholder' => '0.00',
    'decimals' => 2,
    'id' => null,
    'invalid' => null,
])

@php
    $fieldId = $id ?? $name;
    $current = old($name, $value);
    $current = $current === null ? '' : (string) $current;
    $isInvalid = $invalid ?? $errors->has($name);

    // The prefix is whatever the caller passes: a symbol like "$" or the
    // currency code the app already displays ("MAD"). Its width drives the
    // input's left padding so a longer prefix cannot overlap the number.
    $symbolWidth = $symbol ? \Illuminate\Support\Str::length($symbol) : 0;
@endphp

{{--
    Two inputs, one submission: the hidden field carries the raw numeric
    string under the original name, while the visible field is presentation
    only (grouped thousands, right-aligned). The raw value is also rendered
    server-side so the field still posts correctly if the JS never runs.
--}}
<div
    {{ $attributes->class(['stak-currency', 'stak-currency--bare' => ! $symbol, 'is-invalid' => $isInvalid]) }}
    @if ($symbol) style="--stak-currency-symbol-width: {{ $symbolWidth }}ch" @endif
    x-data="stakCurrency({ name: @js($name), value: @js($current), decimals: {{ (int) $decimals }} })"
>
    <input type="hidden" name="{{ $name }}" value="{{ $current }}" x-effect="$el.value = raw">

    @if ($symbol)
        <span class="stak-currency__symbol" aria-hidden="true">{{ $symbol }}</span>
    @endif

    <input
        id="{{ $fieldId }}"
        type="text"
        inputmode="decimal"
        autocomplete="off"
        placeholder="{{ $placeholder }}"
        class="form-control stak-currency__input {{ $isInvalid ? 'is-invalid' : '' }}"
        :value="display"
        @focus="if (raw) display = raw"
        @input="onInput($event)"
        @blur="onBlur()"
    >
</div>

@props([
    'name',
    'options' => [],
    'selected' => null,
    'tones' => [],
    'invalid' => null,
])

@php
    use Illuminate\Support\Str;

    // Semantic defaults for the status vocabularies the app already uses.
    // Orange is deliberately absent: it belongs to primary actions.
    $defaultTones = [
        'active' => 'success',
        'in_progress' => 'warning',
        'paused' => 'warning',
        'on_hold' => 'warning',
        'partial' => 'warning',
        'completed' => 'info',
        'sent' => 'info',
        'open' => 'info',
        'paid' => 'success',
        'done' => 'success',
        'draft' => 'neutral',
        'archived' => 'neutral',
        'written_off' => 'neutral',
        'overdue' => 'danger',
        'disputed' => 'danger',
    ];

    $toneMap = array_merge($defaultTones, $tones);

    $items = collect($options)->map(function ($label, $value) use ($toneMap) {
        // ['active' => 'Active'] and ['active', 'paused'] both work.
        $isList = is_int($value);

        $itemValue = $isList ? (string) $label : (string) $value;
        $itemLabel = $isList ? Str::headline((string) $label) : (string) $label;

        return [
            'value' => $itemValue,
            'label' => $itemLabel,
            'tone' => $toneMap[$itemValue] ?? 'neutral',
        ];
    })->values();

    $current = old($name, $selected);
    $current = $current === null ? '' : (string) $current;

    $isInvalid = $invalid ?? $errors->has($name);
@endphp

<div
    {{ $attributes->class(['stak-pill-select', 'is-invalid' => $isInvalid]) }}
    role="radiogroup"
    aria-label="{{ $attributes->get('aria-label') ?? Str::headline($name) }}"
    x-data="{
        current: @js($current),
        values: @js($items->pluck('value')->all()),
        select(value) {
            this.current = value;
            this.$dispatch('pill-selected', { name: @js($name), value });
        },
        focusBy(step) {
            const buttons = Array.from(this.$el.querySelectorAll('[role=radio]'));
            const index = buttons.indexOf(document.activeElement);

            if (index === -1) {
                buttons[0]?.focus();

                return;
            }

            const next = (index + step + buttons.length) % buttons.length;
            buttons[next].focus();
            this.select(buttons[next].dataset.value);
        },
    }"
    @keydown.arrow-right.prevent="focusBy(1)"
    @keydown.arrow-down.prevent="focusBy(1)"
    @keydown.arrow-left.prevent="focusBy(-1)"
    @keydown.arrow-up.prevent="focusBy(-1)"
>
    <input type="hidden" name="{{ $name }}" value="{{ $current }}" :value="current">

    @foreach ($items as $item)
        <button
            type="button"
            class="stak-pill-select__option {{ $current === $item['value'] ? 'is-selected' : '' }}"
            data-tone="{{ $item['tone'] }}"
            data-value="{{ $item['value'] }}"
            role="radio"
            aria-checked="{{ $current === $item['value'] ? 'true' : 'false' }}"
            :aria-checked="current === @js($item['value']) ? 'true' : 'false'"
            :class="{ 'is-selected': current === @js($item['value']) }"
            @click="select(@js($item['value']))"
        >
            <span class="stak-pill-select__dot" aria-hidden="true"></span>
            <span class="stak-pill-select__label">{{ $item['label'] }}</span>
        </button>
    @endforeach
</div>

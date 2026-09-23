@props([
    'name',
    'options' => [],
    'selected' => null,
    'placeholder' => 'Select an option',
    'searchable' => true,
    'emptyMessage' => 'No matches found',
    'createUrl' => null,
    'createLabel' => 'Create new',
    'invalid' => null,
    'required' => false,
])

@php
    // A random suffix keeps element ids unique when the same field appears in
    // more than one modal on a page (a create and an edit form, say).
    $uid = $name.'-'.\Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6));
    $current = old($name, $selected);
    $current = $current === null ? '' : (string) $current;

    // Accepts Eloquent models, ['value' => ..., 'label' => ...] arrays,
    // value => label pairs (['draft' => 'Draft']), or plain scalars, so
    // callers never have to reshape their data.
    $items = collect($options)
        ->reject(fn ($option) => $option === null)
        ->map(function ($option, $key) {
            if (is_string($key)) {
                return ['value' => $key, 'label' => (string) $option, 'meta' => ''];
            }

            if ($option instanceof \Illuminate\Database\Eloquent\Model) {
                return [
                    'value' => (string) $option->getKey(),
                    'label' => (string) ($option->name ?? $option->title ?? $option->getKey()),
                    'meta' => (string) ($option->company ?? $option->email ?? ''),
                ];
            }

            if (is_array($option)) {
                $label = $option['label'] ?? $option['name'] ?? $option['value'] ?? '';

                return [
                    'value' => (string) ($option['value'] ?? $label),
                    'label' => (string) $label,
                    'meta' => (string) ($option['meta'] ?? ''),
                ];
            }

            return ['value' => (string) $option, 'label' => (string) $option, 'meta' => ''];
        })
        ->map(function ($item) {
            $label = trim($item['label']);

            // Identity colour: a stable hue per record. The orange accent
            // stays reserved for the selected/active state.
            $item['initials'] = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($label, 0, 1)) ?: '#';
            $item['hue'] = crc32($label) % 360;

            return $item;
        })
        ->values();

    // Server-rendered fallback label so the trigger reads correctly before
    // Alpine boots (and stays correct if it never does).
    $selectedItem = $items->firstWhere('value', $current);
    $selectedLabel = $selectedItem['label'] ?? '';

    $isInvalid = $invalid ?? $errors->has($name);
    $panelId = 'combobox-'.$uid.'-panel';
    $listId = 'combobox-'.$uid.'-list';
@endphp

<div
    class="stak-combobox"
    {{ $attributes->except('aria-label') }}
    :class="{ 'stak-combobox--clearable': hasValue }"
    x-data="stakCombobox({
        uid: @js($uid),
        value: @js($current),
        searchable: {{ $searchable ? 'true' : 'false' }},
        required: {{ ($required ?? false) ? 'true' : 'false' }},
        options: @js($items->all()),
    })"
    @keydown="onKeydown($event)"
    @click.outside="close()"
>
    {{-- The submitted field keeps the original name, so validation rules and
         controller code are untouched. --}}
    <input type="hidden" name="{{ $name }}" value="{{ $current }}" :value="value">

    <button
        type="button"
        x-ref="trigger"
        class="form-control stak-combobox__trigger {{ $isInvalid ? 'is-invalid' : '' }}"
        role="combobox"
        aria-haspopup="listbox"
        aria-controls="{{ $panelId }}"
        :aria-expanded="open ? 'true' : 'false'"
        aria-label="{{ $attributes->get('aria-label') ?? \Illuminate\Support\Str::headline($name) }}"
        @click="toggle()"
    >
        <span
            class="stak-avatar stak-avatar--sm"
            @if ($selectedItem) style="--stak-av-hue: {{ $selectedItem['hue'] }}" @endif
            x-show="selected"
            :style="`--stak-av-hue: ${selected?.hue ?? 24}`"
            x-text="selected?.initials ?? ''"
            aria-hidden="true"
        >{{ $selectedItem['initials'] ?? '' }}</span>

        <span
            class="stak-combobox__label{{ $current === '' ? ' stak-combobox__placeholder' : '' }}"
            :class="{ 'stak-combobox__placeholder': ! hasValue }"
            x-text="hasValue ? selectedLabel : @js($placeholder)"
        >{{ $current === '' ? $placeholder : $selectedLabel }}</span>

        <i class="icofont-simple-down stak-combobox__chevron" aria-hidden="true"></i>
    </button>

    {{-- A real button, deliberately outside the trigger: nested buttons are
         invalid HTML and break keyboard activation. --}}
    <button
        type="button"
        class="stak-combobox__clear"
        x-show="hasValue"
        x-cloak
        @click="clear($event)"
        aria-label="Clear {{ \Illuminate\Support\Str::headline($name) }}"
    >
        <i class="icofont-close" aria-hidden="true"></i>
    </button>

    <div
        x-ref="panel"
        id="{{ $panelId }}"
        class="stak-combobox__panel"
        x-show="open"
        x-cloak
        :style="panelStyle"
        x-transition.opacity.duration.120ms
    >
        <div class="stak-combobox__search" x-show="searchable">
            <i class="icofont-search-1" aria-hidden="true"></i>
            <input
                type="text"
                x-ref="search"
                x-model="query"
                @input="onSearch()"
                placeholder="Search…"
                autocomplete="off"
                aria-autocomplete="list"
                :aria-controls="@js($listId)"
                :aria-activedescendant="filtered[activeIndex] ? optionId(activeIndex) : null"
            >
        </div>

        <div class="stak-combobox__list" x-ref="list" id="{{ $listId }}" role="listbox" tabindex="-1" aria-label="{{ $placeholder }}">
            <template x-for="(option, index) in filtered" :key="option.value">
                <button
                    type="button"
                    class="stak-combobox__option"
                    role="option"
                    :id="optionId(index)"
                    :aria-selected="String(option.value) === value ? 'true' : 'false'"
                    :class="{ 'is-selected': String(option.value) === value }"
                    :data-active="index === activeIndex ? 'true' : 'false'"
                    @click="select(option)"
                    @mousemove="activeIndex = index"
                >
                    <span class="stak-avatar" :style="`--stak-av-hue: ${option.hue}`" x-text="option.initials" aria-hidden="true"></span>
                    <span class="stak-combobox__option-label" x-text="option.label"></span>
                    <span class="stak-combobox__option-meta" x-show="option.meta" x-text="option.meta"></span>
                    <i class="icofont-check stak-combobox__tick" x-show="String(option.value) === value" aria-hidden="true"></i>
                </button>
            </template>
        </div>

        <div class="stak-combobox__empty" x-show="filtered.length === 0">
            <p x-text="options.length === 0 ? 'Nothing to choose from yet.' : @js($emptyMessage)"></p>

            @if ($createUrl)
                <a href="{{ $createUrl }}" class="stak-combobox__create">
                    <i class="icofont-plus" aria-hidden="true"></i> {{ $createLabel }}
                </a>
            @endif
        </div>
    </div>
</div>

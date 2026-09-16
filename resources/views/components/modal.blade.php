@props([
    'name' => 'modal',
    'title' => '',
    'size' => 'lg',
    'variant' => 'default',
    'open' => false,
    'dismissible' => true,
    'triggerLabel' => null,
    'triggerVariant' => 'primary',
    'triggerClass' => null,
])

@php
    $sizeClass = match ($size) {
        'sm' => 'modal-sm',
        'md' => '',
        'lg' => 'modal-lg',
        'xl' => 'modal-xl',
        default => 'modal-lg',
    };
    $isDanger = $variant === 'danger';
@endphp

<div
    x-data="{ show: @js((bool) $open) }"
    @keydown.escape.window="show = false"
    @open-modal.window="if ($event.detail === '{{ $name }}') show = true"
    @close-modal.window="if ($event.detail === '{{ $name }}') show = false"
>
    @isset($trigger)
        <span class="d-inline-block" @click="show = true" style="cursor:pointer">{{ $trigger }}</span>
    @elseif ($triggerLabel)
        <button type="button" class="btn btn-{{ $triggerVariant }} {{ $triggerClass }}" @click="show = true">{{ $triggerLabel }}</button>
    @endif

    {{-- Backdrop --}}
    <div
        x-cloak
        class="modal-backdrop fade"
        :class="show ? 'show d-block' : 'd-none'"
        @if($dismissible) @click="show = false" @endif
    ></div>

    {{-- Dialog --}}
    <div
        x-cloak
        class="modal fade"
        :class="show ? 'show d-block' : 'd-none'"
        tabindex="-1"
        role="dialog"
        aria-modal="true"
    >
        <div class="modal-dialog modal-dialog-centered {{ $sizeClass }}">
            <div class="modal-content {{ $isDanger ? 'border-danger' : '' }}">
                <div class="modal-header {{ $isDanger ? 'bg-danger text-white' : '' }}">
                    @if($isDanger)
                        <i class="icofont-warning me-1"></i>
                    @endif
                    <h5 class="modal-title fs-14 fw-semibold {{ $isDanger ? 'text-white' : '' }}">{{ $title }}</h5>
                    @if ($dismissible)
                        <button type="button" class="btn-close {{ $isDanger ? 'btn-close-white' : '' }}" @click="show = false" aria-label="Close"></button>
                    @endif
                </div>
                <div class="modal-body">
                    {{ $slot }}
                </div>
                @isset($footer)
                    <div class="modal-footer">
                        {{ $footer }}
                    </div>
                @endisset
            </div>
        </div>
    </div>
</div>
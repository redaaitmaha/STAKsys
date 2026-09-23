@props([
    'label' => '',
    'value' => '',
    'hint' => null,
    'icon' => null,
    'accent' => 'orange', // orange | indigo | sky | amber | red
    'href' => null,
])

@php
    // One CSS variable drives tint, border, glow and label color, so a
    // theme switch never leaves baked-in light-only values behind.
    $accentColor = match ($accent) {
        'indigo' => '#6366f1',
        'sky' => '#0ea5e9',
        'amber' => '#f59e0b',
        'red' => '#ef4444',
        default => 'var(--stak-accent-500)',
    };
@endphp

@php $tag = $href ? 'a' : 'div'; @endphp

<{{ $tag }}
    {{ $attributes->class(['stat-card']) }}
    @if ($href) href="{{ $href }}" @else tabindex="-1" @endif
    style="--stat-accent: {{ $accentColor }};"
>
    <span class="stat-card__arrow icofont-arrow-right" aria-hidden="true"></span>
    <div class="stat-card__row">
        <div class="stat-card__main">
            <p class="stat-card__label">{{ $label }}</p>
            <p class="stat-card__value">{{ $value }}</p>
            @if ($hint)
                <p class="stat-card__hint">{{ $hint }}</p>
            @endif
            @isset($extra)
                <div class="stat-card__extra">{{ $extra }}</div>
            @endisset
        </div>
        @if ($icon)
            <span class="stat-card__icon" aria-hidden="true">
                <i class="icofont-{{ $icon }}"></i>
            </span>
        @endif
    </div>
    @isset($trend)
        <div class="stat-card__trend">{{ $trend }}</div>
    @endisset
</{{ $tag }}>

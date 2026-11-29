@props([
    'variant' => 'primary', // primary | secondary | ghost | danger | outline-danger | outline-primary
    'size' => 'md',         // sm | md | lg
    'type' => 'button',
    'href' => null,
    'icon' => null,
    'loading' => false,
    'disabled' => false,
])

@php
    $base = match ($variant) {
        'secondary' => 'btn-light border',
        'ghost' => 'btn-light border-0',
        'danger' => 'btn-danger',
        'outline-danger' => 'btn-outline-danger',
        'outline-primary' => 'btn-outline-primary',
        default => 'btn-primary',
    };
    $sizeClass = match ($size) {
        'sm' => 'btn-sm',
        'lg' => 'btn-lg',
        default => '',
    };
    $classes = trim("btn {$base} {$sizeClass}");
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class([$classes, 'disabled' => $loading || $disabled]) }} @if ($loading || $disabled) aria-disabled="true" @endif>
        @if ($loading)
            <span class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span>
        @elseif ($icon)
            <i class="icofont-{{ $icon }} me-1" aria-hidden="true"></i>
        @endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->class([$classes]) }} @if ($loading || $disabled) disabled @endif>
        @if ($loading)
            <span class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span>
        @elseif ($icon)
            <i class="icofont-{{ $icon }} me-1" aria-hidden="true"></i>
        @endif
        {{ $slot }}
    </button>
@endif

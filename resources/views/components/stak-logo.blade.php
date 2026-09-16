@props([
    'variant' => 'full_color',
    'alt' => 'STAK',
])

@php
    $path = config('logos.' . $variant, config('logos.full_color'));
@endphp

<img src="{{ asset($path) }}" alt="{{ $alt }}" {{ $attributes }} />
@props([
    'variant' => 'text',
    'count' => 1,
    'height' => null,
    'width' => null,
    'class' => '',
])

@php
    $style = '';
    if ($height) $style .= "height:{$height}px;";
    if ($width) $style .= "width:{$width}px;";

    $baseClass = match ($variant) {
        'card' => 'skeleton-pulse skeleton-card',
        'stat-card' => 'skeleton-pulse skeleton-stat-card',
        'table-row' => 'skeleton-pulse skeleton-table-row',
        'text' => 'skeleton-pulse skeleton-text',
        default => 'skeleton-pulse skeleton-text',
    };
@endphp

@for ($i = 0; $i < $count; $i++)
    <div class="{{ $baseClass }} {{ $class }}" style="{{ $style }}"></div>
@endfor
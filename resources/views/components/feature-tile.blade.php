@props([
    'title',
    'icon' => null,
    'size' => 'compact', // compact | anchor
])

@php
    $isAnchor = $size === 'anchor';
@endphp

<article {{ $attributes->class([
    'stak-tile',
    'stak-tile--anchor' => $isAnchor,
    'stak-tile--compact' => ! $isAnchor,
]) }}>
    @if ($icon)
        <span class="stak-tile__icon" aria-hidden="true">{!! $icon !!}</span>
    @endif

    <h3 class="stak-tile__title">{{ $title }}</h3>

    <div class="stak-tile__body">{{ $slot }}</div>
</article>
@props([
    'value',
    'label',
    'tier' => 'base', // base | mid | lead
    'icon' => null,
])

@php
    $isLead = $tier === 'lead';
    $isMid = $tier === 'mid';
@endphp

<div {{ $attributes->class([
    'stak-stat',
    'stak-stat--lead' => $isLead,
    'stak-stat--mid' => $isMid,
    'stak-stat--base' => ! $isLead && ! $isMid,
]) }}>
    @if ($icon)
        <span class="stak-stat__icon" aria-hidden="true">{!! $icon !!}</span>
    @endif

    <p class="stak-stat__value">{{ $value }}</p>
    <p class="stak-stat__label">{{ $label }}</p>
</div>
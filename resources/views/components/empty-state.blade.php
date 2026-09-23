@props([
    'title' => '',
    'message' => '',
    'icon' => 'icofont-empty-box',
    'actionRoute' => null,
    'actionLabel' => '+ New',
    'trigger' => false,
    'compact' => false, // in-table variant: smaller, no vertical padding
])

@php $pad = $compact ? 'py-4' : 'py-5'; @endphp

<div class="text-center {{ $pad }}">
    <i class="{{ $icon }} {{ $compact ? 'fs-1' : 'display-3' }} text-muted mb-3 d-block"></i>
    <h5 class="text-muted fw-semibold mb-1 {{ $compact ? 'fs-6' : '' }}">{{ $title }}</h5>
    <p class="text-muted mb-4">{{ $message }}</p>
    @if ($actionRoute)
        <a href="{{ $actionRoute }}" class="btn btn-primary">{{ $actionLabel }}</a>
    @elseif ($trigger)
        <button type="button" class="btn btn-primary" onclick="window.dispatchEvent(new CustomEvent('open-modal', {detail: '{{ $trigger }}'}))">{{ $actionLabel }}</button>
    @endif
</div>
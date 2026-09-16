@props([
    'title' => '',
    'message' => '',
    'icon' => 'icofont-empty-box',
    'actionRoute' => null,
    'actionLabel' => '+ New',
    'trigger' => false,
])

<div class="text-center py-5">
    <i class="{{ $icon }} display-3 text-muted mb-3 d-block"></i>
    <h5 class="text-muted fw-semibold mb-1">{{ $title }}</h5>
    <p class="text-muted mb-4">{{ $message }}</p>
    @if ($actionRoute)
        <a href="{{ $actionRoute }}" class="btn btn-primary">{{ $actionLabel }}</a>
    @elseif ($trigger)
        <button type="button" class="btn btn-primary" onclick="window.dispatchEvent(new CustomEvent('open-modal', {detail: '{{ $trigger }}'}))">{{ $actionLabel }}</button>
    @endif
</div>
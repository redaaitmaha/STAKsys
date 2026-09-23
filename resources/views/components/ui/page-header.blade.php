@props([
    'title' => '',
    'subtitle' => null,
])

<div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
    <div>
        @isset($breadcrumbs)
            {{ $breadcrumbs }}
        @endisset
        <h1 class="h4 mb-0 fw-semibold">{{ $title }}</h1>
        @if ($subtitle)
            <p class="text-muted mb-0">{{ $subtitle }}</p>
        @endif
    </div>
    @isset($actions)
        <div class="d-flex gap-2 flex-wrap">
            {{ $actions }}
        </div>
    @endisset
</div>

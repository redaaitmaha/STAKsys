@props([
    'title' => null,
    'flush' => false, // true = body has no padding, for full-bleed tables
])

<div {{ $attributes->class(['card']) }}>
    @if ($title || isset($actions))
        <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
            <h5 class="card-title mb-0">{{ $title }}</h5>
            @isset($actions)
                {{ $actions }}
            @endisset
        </div>
    @endif
    <div class="{{ $flush ? 'card-body p-0' : 'card-body' }}">
        {{ $slot }}
    </div>
    @isset($footer)
        <div class="card-footer bg-transparent">
            {{ $footer }}
        </div>
    @endisset
</div>

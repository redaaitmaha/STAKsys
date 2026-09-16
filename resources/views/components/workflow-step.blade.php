@props([
    'number',
    'title',
    'last' => false,
])

<li {{ $attributes->class(['stak-step', 'stak-step--last' => $last]) }}>
    <div class="stak-step__marker" aria-hidden="true">
        <span class="stak-step__node">{{ $number }}</span>
        @unless ($last)
            <span class="stak-step__connector"></span>
        @endunless
    </div>

    <div class="stak-step__body">
        <h3 class="stak-step__title">{{ $title }}</h3>
        <p class="stak-step__text">{{ $slot }}</p>
    </div>
</li>
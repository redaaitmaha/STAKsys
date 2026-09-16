@props([
    'name',
    'tagline',
    'price',
    'period' => null,
    'features' => [],
    'cta' => 'Get Started',
    'href' => '/register',
    'featured' => false,
    'badge' => null,
])

@php
    $ctaClass = $featured ? 'stak-btn stak-btn--solid' : 'stak-btn stak-btn--ghost';
@endphp

<article {{ $attributes->class([
    'stak-tier',
    'stak-tier--featured' => $featured,
]) }}>
    @if ($featured && $badge)
        <span class="stak-tier__badge">{{ $badge }}</span>
    @endif

    <header class="stak-tier__head">
        <h3 class="stak-tier__name">{{ $name }}</h3>
        <p class="stak-tier__tagline">{{ $tagline }}</p>
    </header>

    <p class="stak-tier__price">
        <span class="stak-tier__amount">{{ $price }}</span>
        @if ($period)
            <span class="stak-tier__period">{{ $period }}</span>
        @endif
    </p>

    <ul class="stak-tier__list">
        @foreach ($features as $feature)
            <li class="stak-tier__item">
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                <span>{{ $feature }}</span>
            </li>
        @endforeach
    </ul>

    <a href="{{ $href }}" class="{{ $ctaClass }} stak-tier__cta">{{ $cta }}</a>
</article>
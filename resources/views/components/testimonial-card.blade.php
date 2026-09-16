@props([
    'quote',
    'name',
    'role',
    'initials',
    'tone' => 'orange', // orange | blue | violet | teal
    'featured' => false,
])

<figure {{ $attributes->class([
    'stak-quote',
    'stak-quote--featured' => $featured,
]) }}>
    <div class="stak-quote__stars" aria-label="5 out of 5 stars">
        @for ($i = 0; $i < 5; $i++)
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 15.27 16.18 19l-1.64-7.03L20 7.24l-7.19-.61L10 0 7.19 6.63 0 7.24l5.46 4.73L3.82 19 10 15.27Z"/></svg>
        @endfor
    </div>

    <blockquote class="stak-quote__text">{{ $quote }}</blockquote>

    <figcaption class="stak-quote__author">
        <span class="stak-quote__avatar stak-quote__avatar--{{ $tone }}" aria-hidden="true">{{ $initials }}</span>
        <span>
            <span class="stak-quote__name">{{ $name }}</span>
            <span class="stak-quote__role">{{ $role }}</span>
        </span>
    </figcaption>
</figure>
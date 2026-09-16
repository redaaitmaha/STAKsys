@props([
    'question',
    'open' => false,
])

<details class="stak-faq" @if ($open) open @endif>
    <summary class="stak-faq__summary">
        <span class="stak-faq__question">{{ $question }}</span>
        <span class="stak-faq__icon" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
        </span>
    </summary>

    <div class="stak-faq__content">
        <div class="stak-faq__inner">
            <p>{{ $slot }}</p>
        </div>
    </div>
</details>
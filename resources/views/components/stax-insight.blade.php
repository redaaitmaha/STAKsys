@props(['insight'])

@php
    // Mood variants live in componets/_creator.scss (stax-insight--*);
    // every colour there tracks the design tokens and flips with the theme.
    $moodClass = match ($insight['mood'] ?? 'idle') {
        'alert' => 'stax-insight--alert',
        'celebration' => 'stax-insight--celebration',
        default => 'stax-insight--idle',
    };
@endphp

<div
    x-data="{ visible: true }"
    x-show="visible"
    x-cloak
    x-transition.opacity.duration.200ms
>
    <div
        class="stax-insight {{ $moodClass }} position-relative overflow-hidden mb-4"
        role="status"
        aria-live="polite"
    >
        {{-- mood accent bar --}}
        <span class="stax-insight__edge" aria-hidden="true"></span>

        <div class="d-flex align-items-center gap-3 flex-wrap px-3 py-3 ps-4">

            {{-- Mascot in rounded corner container --}}
            <div class="stax-insight__mascot flex-shrink-0 d-flex align-items-center justify-content-center">
                <img src="{{ asset('images/stax/'.$insight['mood'].'.png') }}"
                     alt="Stax mascot"
                     onerror="this.style.display = 'none'">
            </div>

            {{-- Message --}}
            <div class="flex-grow-1 my-1" style="min-width: 220px;">
                <p class="mb-0 fw-medium" data-stax-tip="{{ $insight['state'] }}" style="font-size: .9rem; line-height: 1.5;">
                    {{ $insight['message'] }}
                </p>
            </div>

            {{-- Action --}}
            @if ($insight['action_label'] && $insight['action_url'])
                <a href="{{ $insight['action_url'] }}"
                   class="btn btn-sm text-nowrap my-1 fw-semibold px-3 stax-insight__action">
                    {{ $insight['action_label'] }} <i class="icofont-arrow-right ms-1"></i>
                </a>
            @endif

            {{-- Dismiss --}}
            <button
                type="button"
                class="btn-close ms-auto my-1"
                aria-label="Dismiss Stax insight"
                @click="
                    visible = false;
                    fetch('{{ route('stax-insight.dismiss') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({
                            mood: '{{ $insight['mood'] }}',
                            state: '{{ $insight['state'] }}',
                        })
                    }).catch(() => {});
                "
            ></button>
        </div>
    </div>
</div>

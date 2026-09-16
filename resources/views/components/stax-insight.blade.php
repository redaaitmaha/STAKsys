@props(['insight'])

@php
    $moodConfig = [
        'alert' => (object) [
            'tint' => 'rgba(232, 84, 22, 0.06)',
            'edge' => '#e85416',
            'chip' => '#e85416',
        ],
        'celebration' => (object) [
            'tint' => 'rgba(34, 197, 94, 0.06)',
            'edge' => '#22c55e',
            'chip' => '#22c55e',
        ],
        'idle' => (object) [
            'tint' => 'rgba(148, 163, 184, 0.08)',
            'edge' => '#94a3b8',
            'chip' => '#64748b',
        ],
    ];
    $mood = $moodConfig[$insight['mood']] ?? $moodConfig['idle'];
@endphp

<div
    x-data="{ visible: true }"
    x-show="visible"
    x-cloak
    x-transition.opacity.duration.200ms
>
    <div
        class="stax-insight position-relative overflow-hidden mb-4"
        style="
            background: linear-gradient(135deg, #ffffff 0%, {{ $mood->tint }} 100%);
            border: 1px solid rgba(0,0,0,0.06);
            border-radius: 1rem;
            box-shadow: 0 1px 2px rgba(16,24,40,.05), 0 8px 24px -12px rgba(16,24,40,.12);
        "
        role="status"
        aria-live="polite"
    >
        {{-- mood accent bar --}}
        <span aria-hidden="true"
              style="position:absolute; inset:0 auto 0 0; width:5px; background: linear-gradient(180deg, {{ $mood->edge }}, {{ $mood->edge }}cc); border-radius: 5px 0 0 5px;"></span>

        <div class="d-flex align-items-center gap-3 flex-wrap px-3 py-3 ps-4">

            {{-- Mascot in rounded corner container --}}
            <div
                class="flex-shrink-0 d-flex align-items-center justify-content-center"
                style="width:52px; height:52px; border-radius:14px; background:{{ $mood->chip }}1a; border:1px solid {{ $mood->chip }}40; box-shadow: inset 0 1px 4px {{ $mood->chip }}26;"
            >
                <img src="{{ asset('images/stax/'.$insight['mood'].'.png') }}"
                     alt="Stax mascot"
                     style="width:44px; height:44px; object-fit:contain; border-radius:10px;"
                     onerror="this.style.display = 'none'">
            </div>

            {{-- Message --}}
            <div class="flex-grow-1 my-1" style="min-width: 220px;">
                <p class="mb-0 text-dark fw-medium" data-stax-tip="{{ $insight['state'] }}" style="font-size: .9rem; line-height: 1.5;">
                    {{ $insight['message'] }}
                </p>
            </div>

            {{-- Action --}}
            @if ($insight['action_label'] && $insight['action_url'])
                <a href="{{ $insight['action_url'] }}"
                   class="btn btn-sm text-nowrap my-1 fw-semibold px-3"
                   style="background: {{ $mood->edge }}; border-color: {{ $mood->edge }}; color: #fff; border-radius: 999px; box-shadow: 0 2px 8px {{ $mood->edge }}40;"
                   onmouseover="this.style.filter='brightness(1.08)'"
                   onmouseout="this.style.filter='none'">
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

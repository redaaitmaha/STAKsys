@props([
    'name',
    'title' => null,
    'subtitle' => null,
    'size' => 'md',
    'open' => false,
    'dismissible' => true,
    'variant' => 'default',
])

@php
    $isOpen = (bool) $open;
    $sizeClasses = match ($size) {
        'sm' => 'modal-sm',
        'lg' => 'modal-lg',
        'xl' => 'modal-xl',
        default => 'modal-md',
    };

    $title = $title ?? __('stak::modals.' . $name . '.title');
@endphp

{{--
    One modal shell for the whole app.

    Visibility is owned by x-show alone. `x-cloak` hides the overlay before
    Alpine boots, and `.stak-modal` is `display: flex` in CSS — it must NOT be
    `display: none`, because Alpine's x-show only clears the inline display it
    set itself, so a CSS-level `display: none` would win and the panel could
    never appear.

    There is deliberately no `@click.outside` on the panel: an outside handler
    is bound on `document`, and on the very click that opens the modal the
    panel has already gained size by the time the event finishes bubbling, so
    it matched its own opening click and slammed the modal shut. Outside clicks
    are handled by `@click.self` on the overlay instead, which can never match
    a click on the trigger button.

    Contract (unchanged): open with
      window.dispatchEvent(new CustomEvent('open-modal', { detail: '<name>' }))
    close with `$dispatch('close-modal', '<name>')`.
--}}
<div
    id="modal-{{ $name }}"
    class="stak-modal {{ $sizeClasses }}{{ $variant === 'danger' ? ' stak-modal--danger' : '' }}"
    x-data="{
        isOpen: @json($isOpen),
        closing: false,
        closingTimer: null,
        lastFocused: null,

        show() {
            clearTimeout(this.closingTimer);
            this.closing = false;
            this.lastFocused = document.activeElement;
            this.isOpen = true;
            document.body.style.overflow = 'hidden';
            this.$nextTick(() => this.$refs.panel?.focus({ preventScroll: true }));
        },

        close() {
            if (! this.isOpen || this.closing) return;

            this.closing = true;
            this.closingTimer = setTimeout(() => {
                this.isOpen = false;
                this.closing = false;
                document.body.style.overflow = '';
                this.lastFocused?.focus?.({ preventScroll: true });
            }, 120);
        },
    }"
    x-init="if (@json($isOpen)) show()"
    x-show="isOpen"
    x-cloak
    :class="{ 'is-closing': closing }"
    x-on:open-modal.window="if ($event.detail === '{{ $name }}') show()"
    x-on:close-modal.window="if ($event.detail === '{{ $name }}') close()"
    x-on:keydown.escape.window="if (@json($dismissible)) close()"
    x-on:click.self="if (@json($dismissible)) close()"
    role="dialog"
    aria-modal="true"
    aria-labelledby="modal-{{ $name }}-title"
>
    <div class="stak-modal__backdrop" aria-hidden="true"></div>

    <div class="stak-modal__content" x-ref="panel" tabindex="-1">
        <div class="stak-modal__header">
            <div class="stak-modal__heading">
                <h4 id="modal-{{ $name }}-title" class="stak-modal__title">{{ $title }}</h4>
                @if ($subtitle)
                    <p class="stak-modal__subtitle">{{ $subtitle }}</p>
                @endif
            </div>

            @if ($dismissible)
                <button
                    type="button"
                    class="stak-modal__close"
                    aria-label="{{ __('Close') }}"
                    x-on:click="close()"
                >
                    <i class="icofont-close" aria-hidden="true"></i>
                </button>
            @endif
        </div>

        <div class="stak-modal__body">
            {{ $slot }}
        </div>

        @if (isset($footer))
            <div class="stak-modal__footer">
                {{ $footer }}
            </div>
        @endif
    </div>
</div>

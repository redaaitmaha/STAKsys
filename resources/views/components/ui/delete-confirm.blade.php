@props([
    'description' => 'This action cannot be undone.',
    'method' => 'DELETE',
])

@php
    // Registered destroy routes use the DELETE method.
    $method = $method ?? 'DELETE';
@endphp

{{-- One shared confirm dialog for every delete action in the app. Table rows
     dispatch `open-delete-modal` with { url, name }, and the dialog itself
     lives once in the app layout.

     It renders through the same .stak-modal shell as every other modal, so
     there is a single modal implementation to keep correct — including the
     visibility rules documented in _modals.scss (x-show owns display, the
     overlay closes on `@click.self`, never `@click.outside`). --}}
<div
    x-data="{
        show: false,
        closing: false,
        closingTimer: null,
        url: '',
        name: '',

        open(detail) {
            clearTimeout(this.closingTimer);
            this.closing = false;
            this.url = detail.url;
            this.name = detail.name;
            this.$refs.form.action = detail.url;
            this.show = true;
            document.body.style.overflow = 'hidden';
            this.$nextTick(() => this.$refs.panel?.focus({ preventScroll: true }));
        },

        close() {
            if (! this.show || this.closing) return;

            this.closing = true;
            this.closingTimer = setTimeout(() => {
                this.show = false;
                this.closing = false;
                document.body.style.overflow = '';
            }, 120);
        },
    }"
    @open-delete-modal.window="open($event.detail)"
    x-show="show"
    x-cloak
    :class="{ 'is-closing': closing }"
    x-on:keydown.escape.window="close()"
    x-on:click.self="close()"
    role="dialog"
    aria-modal="true"
    aria-labelledby="shared-delete-title"
    class="stak-modal modal-sm stak-modal--danger"
>
    <div class="stak-modal__backdrop" aria-hidden="true"></div>

    <div class="stak-modal__content" x-ref="panel" tabindex="-1">
        <div class="stak-modal__header">
            <div class="stak-modal__heading">
                <h4 id="shared-delete-title" class="stak-modal__title">Confirm deletion</h4>
            </div>
            <button type="button" class="stak-modal__close" aria-label="{{ __('Close') }}" x-on:click="close()">
                <i class="icofont-close" aria-hidden="true"></i>
            </button>
        </div>

        <div class="stak-modal__body">
            <p class="fw-semibold text-danger mb-2">Delete <span x-text="name"></span>?</p>
            <p class="text-muted mb-0">{{ $description }}</p>

            <form id="shared-delete-form" x-ref="form" method="POST" action="#">
                @csrf
                @method($method)
            </form>
        </div>

        <div class="stak-modal__footer">
            <button type="button" class="btn btn-light border" x-on:click="close()">Cancel</button>
            <x-ui.submit-button
                form="shared-delete-form"
                variant="danger"
                icon="trash"
                label="Delete"
                saving-label="Deleting…"
            />
        </div>
    </div>
</div>

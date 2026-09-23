<div
    x-data="{
        undoToast(toast) {
            const csrf = document.querySelector('meta[name=csrf-token]').content;
            toast.action.url;
            fetch(toast.action.url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            }).then(r => {
                if (r.ok) location.reload();
            });
        },
    }"
    x-init="
        $nextTick(() => {
            const flash = window.__stakFlash;
            if (flash) {
                $store.toast.add(flash.message, flash.variant, flash.duration ?? 4000, flash.action ?? null);
            }
        })
    "
    class="toast-container position-fixed top-0 end-0 p-3"
    style="z-index: 2000"
    aria-live="polite"
    aria-atomic="true"
>
    <template x-for="toast in $store.toast.items" :key="toast.id">
        <div
            class="toast align-items-center border-0 mb-2 show"
            :class="toast.variant === 'error' ? 'text-bg-danger' : (toast.variant === 'info' ? 'text-bg-primary' : 'text-bg-success')"
            role="alert"
            aria-live="assertive"
            aria-atomic="true"
        >
            <div class="d-flex w-100">
                <div class="toast-body fw-medium d-flex align-items-center gap-2 w-100">
                    <i
                        class="me-1"
                        :class="toast.variant === 'error' ? 'icofont-close-circled' : (toast.variant === 'info' ? 'icofont-envelope' : 'icofont-check-circled')"
                    ></i>
                    <span class="flex-grow-1" x-text="toast.message"></span>
                    <template x-if="toast.action">
                        <button
                            type="button"
                            class="btn btn-sm btn-light ms-2"
                            @click="undoToast(toast)"
                            x-text="toast.action.label"
                        ></button>
                    </template>
                </div>
                <button
                    type="button"
                    class="btn-close btn-close-white me-2 m-auto"
                    @click="$store.toast.remove(toast.id)"
                    aria-label="Close"
                ></button>
            </div>
            <template x-if="toast.action">
                <div class="toast-undo-progress" :style="{ animationDuration: (toast.duration ?? 4000) + 'ms' }"></div>
            </template>
        </div>
    </template>
</div>
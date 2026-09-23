/**
 * Toast store — backs <x-toast> (see resources/views/components/toast.blade.php).
 *
 * Registered as Alpine.store('toast'), so any page can push feedback with
 * $store.toast.add(message, variant, duration, action). Session flashes arrive
 * separately through window.__stakFlash, which the layouts render server-side
 * and the toast component forwards into add().
 *
 * Variants the container understands: 'success' (default), 'error', 'info'.
 * An optional action renders an undo button (e.g. after a delete).
 */
export default function toastStore() {
    return {
        items: [],

        add(message, variant = 'success', duration = 4000, action = null) {
            if (!message) {
                return;
            }

            const id = `toast-${Date.now()}-${Math.random().toString(36).slice(2, 7)}`;

            this.items.push({ id, message, variant, duration, action });

            // Matches the undo countdown bar in the container, which animates
            // over the same duration.
            if (duration > 0) {
                window.setTimeout(() => this.remove(id), duration);
            }
        },

        remove(id) {
            this.items = this.items.filter((toast) => toast.id !== id);
        },
    };
}

import './bootstrap';
import * as bootstrap from 'bootstrap';
import Alpine from 'alpinejs';

window.bootstrap = bootstrap;
window.Alpine = Alpine;

document.addEventListener('alpine:init', () => {
    Alpine.store('toast', {
        items: [],
        uid: 0,

        add(message, variant = 'success', duration = 4000, action = null) {
            const id = ++this.uid;
            this.items.push({ id, message, variant, duration, action });
            window.setTimeout(() => this.remove(id), duration);
        },

        remove(id) {
            this.items = this.items.filter(toast => toast.id !== id);
        },
    });
});

// Topbar notifications: mark all as read
document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-notif-mark-read]');
    if (!button || button.disabled || !button.dataset.url) {
        return;
    }

    const csrf = document.querySelector('meta[name=csrf-token]')?.content;

    fetch(button.dataset.url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrf,
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
        },
    }).then((response) => {
        if (!response.ok) {
            return;
        }

        document.querySelector('.notif-badge')?.remove();

        const headerCount = document.querySelector('[data-notif-header-count]');
        if (headerCount) {
            headerCount.outerHTML = '<span class="text-muted fs-12">All caught up</span>';
        }

        button.disabled = true;

        document.querySelectorAll('.notif-item.is-unread').forEach((item) => {
            item.classList.remove('is-unread');
            item.querySelector('.notif-dot')?.remove();
        });
    }).catch(() => {});
});

Alpine.start();
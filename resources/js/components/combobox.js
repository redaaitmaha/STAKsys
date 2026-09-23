/**
 * Searchable, avatar-enhanced combobox — the replacement for a plain
 * <select> in create/edit modals.
 *
 * Posts through a hidden input that keeps the original field name, so the
 * server contract (validation rules, controller code) is untouched.
 *
 * Config (all supplied by the Blade component):
 *   uid        unique suffix used to build element ids for aria wiring
 *   value      currently selected value (string)
 *   searchable whether the panel shows a search field
 *   options    [{ value, label, meta, initials, hue }, ...]
 */
export default function combobox(config = {}) {
    return {
        uid: config.uid,
        open: false,
        query: '',
        value: config.value === null || config.value === undefined ? '' : String(config.value),
        options: config.options ?? [],
        activeIndex: 0,
        searchable: config.searchable !== false,
        panelStyle: {},
        required: !!config.required,
        onViewportChange: null,
        onSubmit: null,

        init() {
            // `scroll` does not bubble, so the panel follows the trigger via
            // a capture-phase listener — that is what keeps it glued while a
            // modal body scrolls under it.
            this.onViewportChange = () => {
                if (this.open) {
                    this.reposition();
                }
            };

            window.addEventListener('scroll', this.onViewportChange, true);
            window.addEventListener('resize', this.onViewportChange);

            // A hidden input is barred from native constraint validation, so
            // a "required" combobox enforces itself on submit instead.
            if (this.required) {
                const form = this.$el.closest('form');

                this.onSubmit = (event) => {
                    if (this.value === '') {
                        event.preventDefault();
                        this.$refs.trigger?.classList.add('is-invalid');
                        this.show();
                    }
                };

                form?.addEventListener('submit', this.onSubmit);
            }
        },

        destroy() {
            window.removeEventListener('scroll', this.onViewportChange, true);
            window.removeEventListener('resize', this.onViewportChange);

            if (this.onSubmit) {
                this.$el.closest('form')?.removeEventListener('submit', this.onSubmit);
            }
        },

        get filtered() {
            const query = this.query.trim().toLowerCase();

            if (query === '') {
                return this.options;
            }

            return this.options.filter((option) => {
                const haystack = `${option.label} ${option.meta ?? ''}`.toLowerCase();

                return haystack.includes(query);
            });
        },

        get selected() {
            return this.options.find((option) => String(option.value) === this.value) ?? null;
        },

        get selectedLabel() {
            return this.selected?.label ?? '';
        },

        get hasValue() {
            return this.value !== '';
        },

        toggle() {
            this.open ? this.close() : this.show();
        },

        show() {
            this.open = true;
            this.query = '';

            const current = this.filtered.findIndex((option) => String(option.value) === this.value);

            this.activeIndex = current >= 0 ? current : 0;
            this.reposition();

            this.$nextTick(() => {
                (this.searchable ? this.$refs.search : this.$refs.list)?.focus();
                this.scrollActiveIntoView();
            });
        },

        close() {
            this.open = false;
            this.query = '';
        },

        select(option) {
            if (!option) {
                return;
            }

            this.value = String(option.value);
            this.close();
            this.$refs.trigger?.classList.remove('is-invalid');

            // Polling-friendly: anything listening can react without the
            // component knowing what it is used for.
            this.$dispatch('combobox-selected', { value: option.value, label: option.label });
            this.$refs.trigger?.focus();
        },

        clear(event) {
            event?.stopPropagation();

            this.value = '';
            this.query = '';
            this.$dispatch('combobox-selected', { value: null, label: null });
            this.$refs.trigger?.focus();
        },

        move(step) {
            if (this.filtered.length === 0) {
                return;
            }

            this.activeIndex = (this.activeIndex + step + this.filtered.length) % this.filtered.length;
            this.scrollActiveIntoView();
        },

        scrollActiveIntoView() {
            this.$nextTick(() => {
                this.$refs.list?.querySelector('[data-active="true"]')?.scrollIntoView({ block: 'nearest' });
            });
        },

        onSearch() {
            this.activeIndex = 0;
        },

        /**
         * Full keyboard control: the trigger opens and navigates, the search
         * field navigates, arrows wrap, Escape returns focus to the trigger.
         */
        onKeydown(event) {
            switch (event.key) {
                case 'ArrowDown':
                    event.preventDefault();
                    this.open ? this.move(1) : this.show();
                    break;

                case 'ArrowUp':
                    event.preventDefault();
                    this.open ? this.move(-1) : this.show();
                    break;

                case 'Home':
                    if (this.open) {
                        event.preventDefault();
                        this.activeIndex = 0;
                        this.scrollActiveIntoView();
                    }
                    break;

                case 'End':
                    if (this.open) {
                        event.preventDefault();
                        this.activeIndex = Math.max(this.filtered.length - 1, 0);
                        this.scrollActiveIntoView();
                    }
                    break;

                case 'Enter':
                    if (this.open) {
                        event.preventDefault();
                        this.select(this.filtered[this.activeIndex]);
                    }
                    break;

                case ' ':
                    // Space opens the list when focus is on the trigger,
                    // but stays a normal space while searching.
                    if (!this.open && event.target === this.$refs.trigger) {
                        event.preventDefault();
                        this.show();
                    }
                    break;

                case 'Escape':
                    if (this.open) {
                        event.preventDefault();
                        this.close();
                        this.$refs.trigger?.focus();
                    }
                    break;

                case 'Tab':
                    this.close();
                    break;
            }
        },

        /**
         * The panel is a fixed layer rather than an absolutely positioned
         * child: inside a scrollable modal body an in-flow dropdown would be
         * clipped, and this keeps it glued to the trigger instead.
         */
        reposition() {
            const trigger = this.$refs.trigger;

            if (!trigger) {
                return;
            }

            const rect = trigger.getBoundingClientRect();
            const below = window.innerHeight - rect.bottom - 12;
            const openUp = below < 220 && rect.top > below;
            const available = openUp ? rect.top - 12 : below;

            this.panelStyle = {
                position: 'fixed',
                left: `${rect.left}px`,
                width: `${rect.width}px`,
                maxHeight: `${Math.max(160, Math.min(288, available))}px`,
                zIndex: 1080,
                ...(openUp
                    ? { bottom: `${window.innerHeight - rect.top + 6}px` }
                    : { top: `${rect.bottom + 6}px` }),
            };
        },

        optionId(index) {
            return `combobox-${this.uid}-option-${index}`;
        },
    };
}

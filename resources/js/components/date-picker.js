/**
 * Date field backed by Flatpickr.
 *
 * The named input keeps submitting Y-m-d (flatpickr's `dateFormat`), while
 * `altInput` shows a human date ("Sep 21, 2026") — so the POST payload is
 * byte-for-byte what the native <input type="date"> sent before.
 *
 * CSS order matters: flatpickr's stylesheet is imported first, then STAK's
 * overrides, so our tokens win without specificity hacks. Both land in the
 * bundle after app.scss because Vite emits CSS imported from JS last.
 *
 * Config: value (Y-m-d), altFormat, min, max, inputId, invalid
 */
import flatpickr from 'flatpickr';

import 'flatpickr/dist/flatpickr.min.css';
import '../../scss/componets/_datepicker.scss';

export default function datePicker(config = {}) {
    return {
        picker: null,
        classObserver: null,

        init() {
            this.picker = flatpickr(this.$refs.input, {
                dateFormat: 'Y-m-d',
                altInput: true,
                altFormat: config.altFormat ?? 'M j, Y',
                altInputClass: `form-control stak-date__input${config.invalid ? ' is-invalid' : ''}`,
                // onReady fires during flatpickr() itself, before this.picker
                // is assigned — the instance arrives as the third argument.
                onReady: (dates, value, instance) => {
                    if (!instance.altInput) {
                        return;
                    }

                    // flatpickr hides this input, so the id (and therefore the
                    // label's `for`) belongs on the visible one.
                    if (config.inputId) {
                        instance.altInput.id = config.inputId;
                        this.$refs.input.removeAttribute('id');
                    }

                    // Mirror the wrapper's server-rendered invalid state onto
                    // the visible altInput. A reactive caller (:class="...")
                    // updates it live via the x-effect on the wrapper.
                    if (config.invalid) {
                        instance.altInput.classList.add('is-invalid');
                    }
                },
                allowInput: false,
                disableMobile: true,
                minDate: config.min || null,
                maxDate: config.max || null,
                defaultDate: config.value || null,
                onChange: (dates, value) => {
                    // `value` is the formatted Y-m-d string.
                    this.$dispatch('date-selected', { value });
                },
            });

            // A form can drive validity reactively by putting :class="...
            // ? 'is-invalid' : ''" on the component tag — Alpine then re-classes
            // this wrapper. classList is not a reactive source, so a
            // MutationObserver is what keeps the visible altInput in step.
            const sync = () => {
                const on = this.$el.classList.contains('is-invalid');

                this.picker?.altInput?.classList.toggle('is-invalid', on);
            };

            sync();
            this.classObserver = new MutationObserver(sync);
            this.classObserver.observe(this.$el, { attributes: true, attributeFilter: ['class'] });
        },

        destroy() {
            this.classObserver?.disconnect();
            this.picker?.destroy();
        },

        open() {
            this.picker?.open();
        },

        toggle() {
            if (!this.picker) {
                return;
            }

            this.picker.isOpen ? this.picker.close() : this.picker.open();
        },

        clear() {
            this.picker?.clear();
            this.$dispatch('date-selected', { value: '' });
        },
    };
}

/**
 * Money field.
 *
 * Two inputs, one name: the visible field is presentation only (grouped
 * thousands, right-aligned), while a hidden field named exactly what the
 * controller expects carries the raw numeric string — "1200.50", never
 * "1,200.50" — so `numeric` validation and the POST payload are identical to
 * the native number input this replaces.
 *
 * Grouping happens live while typing, and the caret is restored by counting
 * the digits to its left so formatting never yanks the cursor.
 *
 * Config: value (string|number|null), decimals
 */
export default function currencyInput(config = {}) {
    return {
        decimals: config.decimals ?? 2,
        name: config.name ?? '',
        raw: '',
        display: '',

        init() {
            this.raw = this.normalise(config.value ?? '');
            this.display = this.group(this.raw);
        },

        /**
         * Keep digits and a single decimal point. Commas are treated as
         * grouping characters typed by a human, not as decimals.
         */
        normalise(input) {
            let value = String(input).replace(/,/g, '').replace(/[^\d.]/g, '');

            const firstDot = value.indexOf('.');

            if (firstDot !== -1) {
                value = value.slice(0, firstDot + 1) + value.slice(firstDot + 1).replace(/\./g, '');
            }

            return value;
        },

        group(value) {
            if (value === '') {
                return '';
            }

            const [whole, fraction] = value.split('.');
            const grouped = whole.replace(/\B(?=(\d{3})+(?!\d))/g, ',');

            return fraction === undefined ? grouped : `${grouped}.${fraction}`;
        },

        onInput(event) {
            const input = event.target;
            const caret = input.selectionStart ?? input.value.length;
            const significantBefore = (input.value.slice(0, caret).match(/[\d.]/g) ?? []).length;

            this.raw = this.normalise(input.value);
            this.display = this.group(this.raw);
            this.$dispatch('currency-changed', { name: this.name, value: this.raw });

            this.$nextTick(() => {
                if (document.activeElement !== input) {
                    return;
                }

                let seen = 0;
                let position = this.display.length;

                for (let index = 0; index < this.display.length; index += 1) {
                    if (/[\d.]/.test(this.display[index])) {
                        seen += 1;

                        if (seen === significantBefore) {
                            position = index + 1;
                            break;
                        }
                    }
                }

                // Selecting at the end while typing is the least surprising
                // outcome when the caret cannot be mapped.
                if (significantBefore === 0) {
                    position = 0;
                }

                input.setSelectionRange(position, position);
            });
        },

        /**
         * Normalise on blur so the posted value is always a clean decimal
         * ("1200" → "1200.00"), matching what a number input would send.
         */
        onBlur() {
            if (this.raw === '' || this.raw === '.') {
                this.raw = '';
                this.display = '';

                return;
            }

            const parsed = Number(this.raw);

            this.raw = Number.isFinite(parsed) ? parsed.toFixed(this.decimals) : '';
            this.display = this.group(this.raw);
            this.$dispatch('currency-changed', { name: this.name, value: this.raw });
        },
    };
}

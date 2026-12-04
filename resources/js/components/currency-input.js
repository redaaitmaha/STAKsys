/** Keep the typed amount visible while editing and submit a canonical decimal string. */
export default function currencyInput(config = {}) {
    return {
        decimals: config.decimals ?? 2,
        name: config.name ?? "",
        raw: "",
        display: "",

        get amountInput() {
            return this.$root.querySelector('input[type="text"]');
        },

        init() {
            this.display = String(config.value ?? "");
            if (this.validate(this.display)) this.format();
        },

        validate(text) {
            let value = text.trim();
            // Grouped pastes with an explicit decimal separator identify the format.
            if (/^\d{1,3}(,\d{3})+\.\d+$/.test(value)) {
                value = value.replaceAll(",", "");
            } else if (/^\d{1,3}(\.\d{3})+,\d+$/.test(value)) {
                value = value.replaceAll(".", "").replace(",", ".");
            } else {
                value = value.replace(",", ".");
            }

            const [whole, fraction = ""] = value.split(".");
            const valid =
                value === "" ||
                (/^(?:\d+(?:\.\d*)?|\.\d+)$/.test(value) &&
                    fraction.length <= this.decimals);
            this.raw =
                valid && value !== ""
                    ? (whole || "0") + (fraction ? "." + fraction : "")
                    : "";
            this.amountInput.setCustomValidity(
                valid
                    ? ""
                    : "Enter a non-negative amount such as 1200.50 or 1200,50.",
            );
            return valid;
        },

        format() {
            if (!this.raw) {
                this.display = "";
                return;
            }
            const [integer, fraction = ""] = this.raw.split(".");
            const whole = integer.replace(/^0+(?=\d)/, "");
            const suffix = this.decimals
                ? "." + fraction.padEnd(this.decimals, "0")
                : "";
            this.raw = whole + suffix;
            this.display = whole.replace(/\B(?=(\d{3})+(?!\d))/g, ",") + suffix;
        },

        onInput(event) {
            this.display = event.target.value;
            this.validate(this.display);
            this.$dispatch("currency-changed", {
                name: this.name,
                value: this.raw,
            });
        },

        onBlur() {
            if (this.amountInput.validity.valid) this.format();
            this.$dispatch("currency-changed", {
                name: this.name,
                value: this.raw,
            });
        },
    };
}

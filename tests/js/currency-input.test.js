import assert from "node:assert/strict";
import test from "node:test";
import currencyInput from "../../resources/js/components/currency-input.js";

function field() {
    const component = currencyInput();
    const input = {
        validity: { valid: true },
        setCustomValidity(message) {
            this.validity.valid = !message;
        },
    };
    component.$root = { querySelector: () => input };
    component.$dispatch = () => {};
    return component;
}

test("typing a comma decimal preserves the cents through blur", () => {
    const amount = field();
    for (const value of ["120", "120,", "120,5", "120,50"]) {
        amount.onInput({ target: { value } });
        assert.equal(amount.display, value);
        assert.equal(amount.amountInput.validity.valid, true);
    }
    amount.onBlur();
    assert.equal(amount.raw, "120.50");
});

test("grouped pastes and large decimal strings preserve exact digits", () => {
    for (const [input, raw] of [
        ["1,234.50", "1234.50"],
        ["1.234,50", "1234.50"],
        ["9007199254740993.05", "9007199254740993.05"],
    ]) {
        const amount = field();
        amount.onInput({ target: { value: input } });
        amount.onBlur();
        assert.equal(amount.raw, raw);
    }
});

test("invalid values clear the posted amount and remain visible for correction", () => {
    const amount = field();
    for (const value of ["-25", "1,234", "1.999", "1..2", "MAD 10"]) {
        amount.onInput({ target: { value: "50" } });
        amount.onInput({ target: { value } });
        amount.onBlur();
        assert.equal(amount.amountInput.validity.valid, false);
        assert.equal(amount.raw, "");
        assert.equal(amount.display, value);
    }
    amount.onInput({ target: { value: "0" } });
    amount.onBlur();
    assert.equal(amount.amountInput.validity.valid, true);
    assert.equal(amount.raw, "0.00");
});

<x-app-layout>
    @section('title', 'Invoice Creator')

    <x-slot name="header">
        <x-ui.page-header title="Invoice Creator" subtitle="Fill the form — the invoice updates live.">
            <x-slot name="actions">
                <x-ui.button variant="secondary" :href="route('invoices.index')" icon="arrow-left">Back to invoices</x-ui.button>
            </x-slot>
        </x-ui.page-header>
    </x-slot>

    {{-- All page styles live in componets/_creator.scss, on the tokens. --}}

    <div class="row g-4" x-data="invoiceCreator()" x-init="init()">

        {{-- ================= LEFT: multi-step form ================= --}}
        <div class="col-xl-7">
            <x-ui.card class="creator-form">
                {{-- progress indicator --}}
                <div class="d-flex align-items-center mb-4">
                    <template x-for="(label, i) in ['Client', 'Billing', 'Items', 'Payment']" :key="i">
                        <div class="d-flex align-items-center flex-fill" style="min-width:0">
                            <span class="creator-progress-dot"
                                  :class="{ current: step === i+1, done: step > i+1 }"
                                  x-text="step > i+1 ? '✓' : (i+1)"></span>
                            <span class="ms-2 d-none d-md-inline small fw-medium creator-progress-label"
                                  :class="{ 'creator-progress-label--current': step === i+1 }"
                                  x-text="label"></span>
                            <div class="creator-progress-line" :class="{ done: step > i+1 }" x-show="i < 3"></div>
                        </div>
                    </template>
                </div>

                <form id="create-invoice-form" method="POST" action="{{ route('invoices.creator.store') }}" x-on:submit="submitForm($event)">
                    @csrf

                    {{-- ============ STEP 1: client ============ --}}
                    <div class="creator-step" :class="{ active: step === 1 }">
                        <div class="mb-3">
                            <x-ui.field label="Select client" name="client_id">
                                <x-ui.combobox
                                    name="client_id"
                                    :options="$clients"
                                    :selected="$preselectedClientId ?? null"
                                    placeholder="— choose an existing client —"
                                    aria-label="Client"
                                    x-on:combobox-selected="clientId = $event.detail.value ?? ''; onClientChange()"
                                />
                            </x-ui.field>
                        </div>

                        <div class="text-center text-muted small my-3">or</div>

                        <div class="border rounded-3 p-3 bg-light-subtle" x-show="clientId === ''" x-cloak>
                            <p class="fw-semibold mb-2 fs-14">Add a new client</p>
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <x-ui.field label="Full name" name="new_client.name" required>
                                        <input type="text" id="new_client.name" class="form-control form-control-sm" placeholder="Full name"
                                               name="new_client[name]" x-model="newClient.name">
                                    </x-ui.field>
                                </div>
                                <div class="col-md-6">
                                    <x-ui.field label="Email" name="new_client.email">
                                        <input type="email" id="new_client.email" class="form-control form-control-sm" placeholder="Email"
                                               name="new_client[email]" x-model="newClient.email">
                                    </x-ui.field>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <x-ui.button class="px-4" x-on:click="step = 2" x-bind:disabled="!clientChosen">
                                Next <span x-text="(step) + '/4'"></span> <i class="icofont-arrow-right ms-1"></i>
                            </x-ui.button>
                        </div>
                    </div>

                    {{-- ============ STEP 2: billing details ============ --}}
                    <div class="creator-step" :class="{ active: step === 2 }">
                        <p class="text-muted small mb-3">Billing details for <strong x-text="billingName()"></strong> — saved to the client record on submit.</p>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <x-ui.field label="Company name" name="new_client.company">
                                    <input type="text" id="new_client.company" class="form-control" placeholder="Company" name="new_client[company]" x-model="billing.company">
                                </x-ui.field>
                            </div>
                            <div class="col-md-6">
                                <x-ui.field label="Tax ID / VAT number" name="new_client.tax_id">
                                    <input type="text" id="new_client.tax_id" class="form-control" placeholder="ICE / VAT / IF" name="new_client[tax_id]" x-model="billing.tax_id">
                                </x-ui.field>
                            </div>
                            <div class="col-12">
                                <x-ui.field label="Address" name="new_client.address">
                                    <input type="text" id="new_client.address" class="form-control" placeholder="Street address" name="new_client[address]" x-model="billing.address">
                                </x-ui.field>
                            </div>
                            <div class="col-md-4">
                                <x-ui.field label="City" name="new_client.city">
                                    <input type="text" id="new_client.city" class="form-control" placeholder="City" name="new_client[city]" x-model="billing.city">
                                </x-ui.field>
                            </div>
                            <div class="col-md-4">
                                <x-ui.field label="State / Region" name="new_client.state">
                                    <input type="text" id="new_client.state" class="form-control" placeholder="State" name="new_client[state]" x-model="billing.state">
                                </x-ui.field>
                            </div>
                            <div class="col-md-4">
                                <x-ui.field label="ZIP" name="new_client.zip">
                                    <input type="text" id="new_client.zip" class="form-control" placeholder="ZIP" name="new_client[zip]" x-model="billing.zip">
                                </x-ui.field>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between mt-4">
                            <x-ui.button variant="secondary" x-on:click="step = 1" icon="arrow-left">Back</x-ui.button>
                            <x-ui.button class="px-4" x-on:click="step = 3">
                                Next <span x-text="step + '/4'"></span> <i class="icofont-arrow-right ms-1"></i>
                            </x-ui.button>
                        </div>
                    </div>

                    {{-- ============ STEP 3: line items ============ --}}
                    <div class="creator-step" :class="{ active: step === 3 }">
                        <div class="border rounded-3 p-3 bg-light-subtle mb-3">
                            <template x-for="(item, index) in items" :key="item.id">
                                <div class="row g-2 align-items-center mb-2 line-row">
                                    <div class="col-md-5 col-12">
                                        <label class="visually-hidden" :for="`item-${index}-description`">Description</label>
                                        <input type="text" :id="`item-${index}-description`" class="form-control form-control-sm" placeholder="Description"
                                               :name="`items[${index}][description]`" x-model="item.description">
                                    </div>
                                    <div class="col-4 col-md-2">
                                        <label class="visually-hidden" :for="`item-${index}-quantity`">Quantity</label>
                                        <input type="number" :id="`item-${index}-quantity`" step="0.01" min="0.01" class="form-control form-control-sm" placeholder="Qty"
                                               :name="`items[${index}][quantity]`" x-model.number="item.quantity">
                                    </div>
                                    <div class="col-4 col-md-2">
                                        <label class="visually-hidden" :for="`item-${index}-unit-price`">Price</label>
                                        <input type="number" :id="`item-${index}-unit-price`" step="0.01" min="0" class="form-control form-control-sm" placeholder="Price"
                                               :name="`items[${index}][unit_price]`" x-model.number="item.unit_price">
                                    </div>
                                    <div class="col-3 col-md-2 text-end small fw-semibold text-nowrap">
                                        <span x-text="fmt(item.quantity * item.unit_price)"></span>
                                    </div>
                                    <div class="col-1 text-end">
                                        <x-ui.button variant="outline-danger" size="sm" class="border-0" icon="trash"
                                                     x-show="items.length > 1" x-on:click="removeItem(index)"
                                                     aria-label="Remove line" />
                                    </div>
                                </div>
                            </template>
                            <x-ui.button variant="outline-primary" size="sm" icon="plus" x-on:click="addItem()">Add line</x-ui.button>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-4">
                                <x-ui.field label="Discount" name="discount">
                                    <input type="number" id="discount" step="0.01" min="0" class="form-control" name="discount" x-model.number="discount" placeholder="0.00">
                                </x-ui.field>
                            </div>
                            <div class="col-md-4">
                                <x-ui.field label="Tax rate %" name="tax_rate">
                                    <input type="number" id="tax_rate" step="0.01" min="0" max="100" class="form-control" name="tax_rate" x-model.number="taxRate" placeholder="e.g. 20">
                                </x-ui.field>
                            </div>
                            <div class="col-md-4">
                                <x-ui.field label="Currency" name="currency">
                                    <x-ui.combobox
                                        name="currency"
                                        :options="['MAD', 'USD', 'EUR', 'GBP', 'CHF', 'CAD', 'AUD', 'JPY', 'CNY', 'AED', 'SAR', 'TND', 'DZD', 'EGP']"
                                        :selected="auth()->user()->currencyCode()"
                                        :searchable="false"
                                        placeholder="Select currency"
                                        aria-label="Currency"
                                        x-on:combobox-selected="currency = $event.detail.value"
                                    />
                                </x-ui.field>
                            </div>
                        </div>
                        @error('items') <div class="text-danger small mt-1">{{ $message }}</div> @enderror

                        <div class="d-flex justify-content-between mt-4">
                            <x-ui.button variant="secondary" x-on:click="step = 2" icon="arrow-left">Back</x-ui.button>
                            <x-ui.button class="px-4" x-on:click="step = 4">
                                Next <span x-text="step + '/4'"></span> <i class="icofont-arrow-right ms-1"></i>
                            </x-ui.button>
                        </div>
                    </div>

                    {{-- ============ STEP 4: payment info ============ --}}
                    <div class="creator-step" :class="{ active: step === 4 }">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <x-ui.field label="Payable in (method)" name="payment_method">
                                    <x-ui.combobox
                                        name="payment_method"
                                        :options="['Bank transfer', 'Cash', 'Card', 'PayPal', 'Crypto (USDT)', 'Crypto (BTC)', 'Crypto (ETH)', 'Other']"
                                        :searchable="false"
                                        placeholder="—"
                                        aria-label="Payable in"
                                        x-on:combobox-selected="payment.method = $event.detail.value ?? ''"
                                    />
                                </x-ui.field>
                            </div>
                            <div class="col-md-6">
                                <x-ui.field label="Payment terms" name="payment_terms">
                                    <x-ui.combobox
                                        name="payment_terms"
                                        :options="['' => '—', 'on_receipt' => 'Due on receipt', 'net_7' => 'Net 7', 'net_15' => 'Net 15', 'net_30' => 'Net 30', 'net_60' => 'Net 60']"
                                        :searchable="false"
                                        placeholder="—"
                                        aria-label="Payment terms"
                                        x-on:combobox-selected="payment.terms = $event.detail.value ?? ''"
                                    />
                                </x-ui.field>
                            </div>
                            <div class="col-12">
                                <x-ui.field label="Wallet / Account + network or instructions" name="payment_details">
                                    <textarea id="payment_details" class="form-control" rows="3" name="payment_details" x-model="payment.details"
                                              placeholder="e.g. USDT (TRC-20) — TXv9...wallet address, or Bank: Attijariwafa, RIB 007 780 ..."></textarea>
                                </x-ui.field>
                            </div>
                            <div class="col-md-4">
                                <x-ui.field label="Issue date" name="issue_date">
                                    <x-ui.date-picker
                                        name="issue_date"
                                        :value="now()->format('Y-m-d')"
                                        placeholder="Select date"
                                        x-on:date-selected="issueDate = $event.detail.value"
                                    />
                                </x-ui.field>
                            </div>
                            <div class="col-md-4">
                                <x-ui.field label="Due date" name="due_date" help="Auto from the payment terms if blank.">
                                    <x-ui.date-picker
                                        name="due_date"
                                        placeholder="Select date"
                                        x-on:date-selected="dueDate = $event.detail.value"
                                    />
                                </x-ui.field>
                            </div>
                            <div class="col-md-4">
                                <x-ui.field label="Notes" name="notes">
                                    <input type="text" id="notes" class="form-control" name="notes" x-model="notes" placeholder="Optional note for the client">
                                </x-ui.field>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <x-ui.button variant="secondary" x-on:click="step = 3" icon="arrow-left">Back</x-ui.button>
                            <x-ui.submit-button form="create-invoice-form" label="Create Invoice" icon="check-circled" class="px-4 fw-semibold" />
                        </div>
                    </div>
                </form>
            </x-ui.card>
        </div>

        {{-- ================= RIGHT: live preview ================= --}}
        <div class="col-xl-5">
            <div class="preview-sticky">
                <div class="preview-paper p-4">

                    {{-- header --}}
                    <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-3">
                        <div class="d-flex align-items-center gap-2">
                            @if (auth()->user()->logoPath())
                                <img src="{{ auth()->user()->logoUrl() }}" alt="logo" style="max-height: 40px; max-width: 130px; object-fit: contain;">
                            @else
                                <span class="creator-logo-fallback">
                                    {{ substr(auth()->user()->brandInitials(), 0, 2) ?: 'S' }}
                                </span>
                            @endif
                            <div>
                                <p class="mb-0 fw-bold fs-14" x-text="from.name || '{{ auth()->user()->brand_name ?? auth()->user()->name }}'"></p>
                                <p class="mb-0 text-muted fs-11" x-text="from.email || '{{ auth()->user()->email }}'"></p>
                            </div>
                        </div>
                        <div class="text-end">
                            <h5 class="creator-invoice-word">INVOICE</h5>
                            <p class="mb-0 fw-semibold" x-text="@js($nextNumber)"></p>
                            <p class="mb-0 text-muted fs-11">
                                Issued <span x-text="issueDate || '—'"></span>
                                · Due <span x-text="effectiveDueDate() || '—'"></span>
                            </p>
                        </div>
                    </div>

                    {{-- from / to --}}
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <p class="text-muted mb-1 fw-semibold fs-10 text-uppercase creator-eyebrow">From</p>
                            <p class="mb-0 fw-semibold fs-13" x-text="from.name || '{{ auth()->user()->brand_name ?? auth()->user()->name }}'"></p>
                            <p class="mb-0 text-muted fs-11" x-text="from.email || '{{ auth()->user()->email }}'"></p>
                            <p class="mb-0 text-muted fs-11" x-text="from.address || '{{ auth()->user()->brand_address }}'"></p>
                            <p class="mb-0 text-muted fs-11" x-text="from.taxId || '{{ auth()->user()->tax_id ? 'Tax ID: '.auth()->user()->tax_id : '' }}'"></p>
                        </div>
                        <div class="col-6">
                            <p class="text-muted mb-1 fw-semibold fs-10 text-uppercase creator-eyebrow">To</p>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="creator-avatar"
                                      x-text="toInitials()"></span>
                                <p class="mb-0 fw-semibold fs-13" x-text="to.name || 'Select a client'"></p>
                            </div>
                            <p class="mb-0 text-muted fs-11" x-text="to.company"></p>
                            <p class="mb-0 text-muted fs-11" x-text="to.email"></p>
                            <p class="mb-0 text-muted fs-11" x-text="toAddressLine()"></p>
                            <p class="mb-0 text-muted fs-11" x-text="to.taxId ? 'Tax ID: ' + to.taxId : ''"></p>
                        </div>
                    </div>

                    {{-- items table --}}
                    <table class="table table-sm mb-2 fs-12">
                        <thead>
                            <tr class="table-light">
                                <th>Description</th>
                                <th class="text-end">QTY</th>
                                <th class="text-end">Price</th>
                                <th class="text-end">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="(item, index) in items" :key="item.id">
                                <tr>
                                    <td x-text="item.description || '—'"></td>
                                    <td class="text-end" x-text="item.quantity"></td>
                                    <td class="text-end" x-text="fmt(item.unit_price)"></td>
                                    <td class="text-end fw-medium" x-text="fmt(item.quantity * item.unit_price)"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>

                    {{-- totals --}}
                    <div class="ms-auto creator-totals">
                        <div class="d-flex justify-content-between py-1 fs-12">
                            <span class="text-muted">Subtotal</span>
                            <span class="fw-medium" x-text="fmt(subtotal())"></span>
                        </div>
                        <div class="d-flex justify-content-between py-1 fs-12" x-show="discount > 0">
                            <span class="text-muted">Discount</span>
                            <span class="fw-medium text-danger" x-text="'− ' + fmt(discount)"></span>
                        </div>
                        <div class="d-flex justify-content-between py-1 fs-12" x-show="taxRate > 0">
                            <span class="text-muted">Tax <span x-text="'(' + taxRate + '%)'"></span></span>
                            <span class="fw-medium" x-text="fmt(taxAmount())"></span>
                        </div>
                        <div class="d-flex justify-content-between py-2 mt-1 rounded px-2 creator-total-row">
                            <span class="creator-total-text">Total</span>
                            <span class="creator-total-text" x-text="currency + ' ' + fmt(total())"></span>
                        </div>
                    </div>

                    {{-- payment section --}}
                    <div class="creator-pay-box p-3 mt-3" x-show="payment.method || payment.details">
                        <p class="mb-1 fw-semibold fs-12 creator-pay-heading">
                            <i class="icofont-money me-1"></i>Payable in <span x-text="payment.method || '—'"></span>
                        </p>
                        <p class="mb-0 text-muted fs-11 creator-pay-details" x-text="payment.details"></p>
                    </div>

                    <p class="text-center text-muted mb-0 mt-3 fs-10">
                        Powered by <span class="fw-semibold creator-powered">STAK</span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function invoiceCreator() {
            return {
                step: 1,
                clientId: '{{ $preselectedClientId ?? '' }}',
                newClient: { name: '', email: '' },
                billing: { company: '', tax_id: '', address: '', city: '', state: '', zip: '' },
                items: [{ id: 1, description: '', quantity: 1, unit_price: 0 }],
                nextItemId: 2,
                discount: 0,
                taxRate: 0,
                currency: '{{ auth()->user()->currencyCode() }}',
                payment: { method: '', details: '', terms: '' },
                issueDate: new Date().toISOString().slice(0, 10),
                dueDate: '',
                notes: '',
                from: { name: '', email: '', address: '', taxId: '' },
                to: { name: '', company: '', email: '', address: '', city: '', state: '', zip: '', taxId: '' },

                clients: @js($clients->map(fn ($c) => [
                    'id' => $c->id, 'name' => $c->name, 'company' => $c->company, 'email' => $c->email,
                    'address' => $c->address, 'city' => $c->city, 'state' => $c->state, 'zip' => $c->zip,
                    'tax_id' => $c->tax_id,
                ])),

                init() {
                    // prefill From block with the studio's own info
                    this.from = {
                        name: @js(auth()->user()->brand_name ?? auth()->user()->name),
                        email: @js(auth()->user()->email),
                        address: @js(auth()->user()->brand_address),
                        taxId: @js(auth()->user()->tax_id),
                    };

                    // a client linked from their page arrives pre-selected, so
                    // the live preview is populated before the first interaction
                    if (this.clientId !== '') {
                        this.onClientChange();
                    }
                },

                get clientChosen() {
                    return this.clientId !== '' || this.newClient.name.trim() !== '';
                },

                onClientChange() {
                    const c = this.clients.find(c => c.id == this.clientId);
                    if (c) {
                        this.to = {
                            name: c.name || '', company: c.company || '', email: c.email || '',
                            address: c.address || '', city: c.city || '', state: c.state || '',
                            zip: c.zip || '', taxId: c.tax_id || '',
                        };
                        this.billing = {
                            company: c.company || '', tax_id: c.tax_id || '',
                            address: c.address || '', city: c.city || '', state: c.state || '', zip: c.zip || '',
                        };
                        this.newClient.name = '';
                        this.newClient.email = '';
                    } else {
                        this.to = { name: '', company: '', email: '', address: '', city: '', state: '', zip: '', taxId: '' };
                    }
                },

                billingName() {
                    return this.to.name || this.newClient.name || 'the new client';
                },

                toInitials() {
                    const name = this.to.name || this.newClient.name || '··';
                    return name.split(/\s+/).map(w => w[0]).slice(0, 2).join('').toUpperCase();
                },

                // Lives on the component, not on `to`: onClientChange() replaces
                // that object wholesale, which would drop a method defined there.
                toAddressLine() {
                    return [this.to.address, this.to.city, this.to.state, this.to.zip]
                        .filter(Boolean)
                        .join(', ');
                },

                addItem() {
                    this.items.push({ id: this.nextItemId++, description: '', quantity: 1, unit_price: 0 });
                },

                removeItem(index) {
                    if (this.items.length > 1) this.items.splice(index, 1);
                },

                subtotal() {
                    return this.items.reduce((sum, i) => sum + (Number(i.quantity) || 0) * (Number(i.unit_price) || 0), 0);
                },

                taxAmount() {
                    return Math.max(0, this.subtotal() - (Number(this.discount) || 0)) * ((Number(this.taxRate) || 0) / 100);
                },

                total() {
                    return Math.max(0, this.subtotal() - (Number(this.discount) || 0)) + this.taxAmount();
                },

                effectiveDueDate() {
                    if (this.dueDate) return this.dueDate;
                    const days = { on_receipt: 0, net_7: 7, net_15: 15, net_30: 30, net_60: 60 }[this.payment.terms];
                    if (days === undefined) return '';
                    const d = new Date(this.issueDate);
                    d.setDate(d.getDate() + days);
                    return d.toISOString().slice(0, 10);
                },

                fmt(n) {
                    return new Intl.NumberFormat('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(n || 0);
                },

                submitForm(e) {
                    // The date pickers no longer carry native `required`, so the
                    // same guard runs here before the POST goes out.
                    if (! this.issueDate) {
                        e.preventDefault();
                        this.step = 4;
                        alert('Pick an issue date.');

                        return;
                    }

                    // items must have a description on at least one row
                    const valid = this.items.some(i => i.description.trim() !== '');
                    if (! valid) {
                        e.preventDefault();
                        this.step = 3;
                        alert('Add at least one line item with a description.');
                    }
                    // when a new client is being created, billing fields carry their values
                    if (this.clientId === '') {
                        const form = e.target;
                        form.querySelector('[name="new_client[name]"]').value = this.newClient.name;
                        form.querySelector('[name="new_client[email]"]').value = this.newClient.email;
                    }
                    // hidden client id
                    const form = e.target;
                    let hidden = form.querySelector('[name="client_id"]');
                    if (! hidden) {
                        hidden = document.createElement('input');
                        hidden.type = 'hidden';
                        hidden.name = 'client_id';
                        form.appendChild(hidden);
                    }
                    hidden.value = this.clientId;
                },
            };
        }
    </script>
</x-app-layout>

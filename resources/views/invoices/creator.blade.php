<x-app-layout>
    @section('title', 'Invoice Creator')

    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <h4 class="mb-0 fw-semibold">Invoice Creator</h4>
                <p class="text-muted mb-0">Fill the form — the invoice updates live.</p>
            </div>
            <a href="{{ route('invoices.index') }}" class="btn btn-light border">
                <i class="icofont-arrow-left me-1"></i> Back to invoices
            </a>
        </div>
    </x-slot>

    <style>
        .creator-step { display: none; }
        .creator-step.active { display: block; }
        .creator-progress-dot {
            width: 28px; height: 28px; border-radius: 50%;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 12px; font-weight: 600;
            background: #f4f4f5; color: #a1a1aa;
            transition: all .25s ease-out;
        }
        .creator-progress-dot.current { background: #e85416; color: #fff; box-shadow: 0 0 0 4px rgba(232,84,22,.15); }
        .creator-progress-dot.done { background: rgba(232,84,22,.12); color: #e85416; }
        .creator-progress-line { flex: 1; height: 2px; background: #e4e4e7; margin: 0 8px; min-width: 24px; }
        .creator-progress-line.done { background: #e85416; }
        .preview-paper {
            background: #ffffff;
            border: 1px solid #e4e4e7;
            border-radius: 12px;
            box-shadow: 0 12px 40px -16px rgba(16,24,40,.18);
        }
        .preview-sticky { position: sticky; top: 1rem; }
        @media (max-width: 1199.98px) { .preview-sticky { position: static; } }
        .creator-form .form-label { font-size: .8rem; font-weight: 600; color: #52525b; margin-bottom: .25rem; }
        .creator-form .form-control, .creator-form .form-select { border-radius: .5rem; }
        .creator-form .form-control:focus, .creator-form .form-select:focus {
            border-color: #e85416;
            box-shadow: 0 0 0 .2rem rgba(232,84,22,.12);
        }
        .line-row { animation: line-in .25s ease-out; }
        @keyframes line-in { from { opacity: 0; transform: translateY(-4px); } to { opacity: 1; transform: none; } }
    </style>

    <div class="row g-4" x-data="invoiceCreator()" x-init="init()">

        {{-- ================= LEFT: multi-step form ================= --}}
        <div class="col-xl-7">
            <div class="card creator-form">
                <div class="card-body">

                    {{-- progress indicator --}}
                    <div class="d-flex align-items-center mb-4">
                        <template x-for="(label, i) in ['Client', 'Billing', 'Items', 'Payment']" :key="i">
                            <div class="d-flex align-items-center flex-fill" style="min-width:0">
                                <span class="creator-progress-dot"
                                      :class="{ current: step === i+1, done: step > i+1 }"
                                      x-text="step > i+1 ? '✓' : (i+1)"></span>
                                <span class="ms-2 d-none d-md-inline small fw-medium"
                                      :style="step === i+1 ? 'color:#e85416' : 'color:#a1a1aa'"
                                      x-text="label"></span>
                                <div class="creator-progress-line" :class="{ done: step > i+1 }" x-show="i < 3"></div>
                            </div>
                        </template>
                    </div>

                    <form method="POST" action="{{ route('invoices.creator.store') }}" @submit="submitForm($event)">
                        @csrf

                        {{-- ============ STEP 1: client ============ --}}
                        <div class="creator-step" :class="{ active: step === 1 }">
                            <div class="mb-3">
                                <label class="form-label">Select client</label>
                                <select class="form-select" x-model="clientId" @change="onClientChange()">
                                    <option value="">— choose an existing client —</option>
                                    @foreach ($clients as $client)
                                        <option value="{{ $client->id }}">{{ $client->name }}@if($client->company) — {{ $client->company }}@endif</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="text-center text-muted small my-3">or</div>

                            <div class="border rounded-3 p-3 bg-light-subtle" x-show="clientId === ''" x-cloak>
                                <p class="fw-semibold mb-2 fs-14">Add a new client</p>
                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <input type="text" class="form-control form-control-sm" placeholder="Full name *"
                                               name="new_client[name]" x-model="newClient.name">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="email" class="form-control form-control-sm" placeholder="Email"
                                               name="new_client[email]" x-model="newClient.email">
                                    </div>
                                </div>
                                @error('new_client.name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div class="d-flex justify-content-end mt-4">
                                <button type="button" class="btn btn-primary px-4" @click="step = 2" :disabled="!clientChosen">
                                    Next <span x-text="(step) + '/4'"></span> <i class="icofont-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>

                        {{-- ============ STEP 2: billing details ============ --}}
                        <div class="creator-step" :class="{ active: step === 2 }">
                            <p class="text-muted small mb-3">Billing details for <strong x-text="billingName()"></strong> — saved to the client record on submit.</p>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Company name</label>
                                    <input type="text" class="form-control" placeholder="Company" name="new_client[company]" x-model="billing.company">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Tax ID / VAT number</label>
                                    <input type="text" class="form-control" placeholder="ICE / VAT / IF" name="new_client[tax_id]" x-model="billing.tax_id">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Address</label>
                                    <input type="text" class="form-control" placeholder="Street address" name="new_client[address]" x-model="billing.address">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">City</label>
                                    <input type="text" class="form-control" placeholder="City" name="new_client[city]" x-model="billing.city">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">State / Region</label>
                                    <input type="text" class="form-control" placeholder="State" name="new_client[state]" x-model="billing.state">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">ZIP</label>
                                    <input type="text" class="form-control" placeholder="ZIP" name="new_client[zip]" x-model="billing.zip">
                                </div>
                            </div>
                            <div class="d-flex justify-content-between mt-4">
                                <button type="button" class="btn btn-light border" @click="step = 1"><i class="icofont-arrow-left me-1"></i> Back</button>
                                <button type="button" class="btn btn-primary px-4" @click="step = 3">Next <span x-text="step + '/4'"></span> <i class="icofont-arrow-right ms-1"></i></button>
                            </div>
                        </div>

                        {{-- ============ STEP 3: line items ============ --}}
                        <div class="creator-step" :class="{ active: step === 3 }">
                            <div class="border rounded-3 p-3 bg-light-subtle mb-3">
                                <template x-for="(item, index) in items" :key="item.id">
                                    <div class="row g-2 align-items-center mb-2 line-row">
                                        <div class="col-md-5 col-12">
                                            <input type="text" class="form-control form-control-sm" placeholder="Description"
                                                   :name="`items[${index}][description]`" x-model="item.description">
                                        </div>
                                        <div class="col-4 col-md-2">
                                            <input type="number" step="0.01" min="0.01" class="form-control form-control-sm" placeholder="Qty"
                                                   :name="`items[${index}][quantity]`" x-model.number="item.quantity">
                                        </div>
                                        <div class="col-4 col-md-2">
                                            <input type="number" step="0.01" min="0" class="form-control form-control-sm" placeholder="Price"
                                                   :name="`items[${index}][unit_price]`" x-model.number="item.unit_price">
                                        </div>
                                        <div class="col-3 col-md-2 text-end small fw-semibold text-nowrap">
                                            <span x-text="fmt(item.quantity * item.unit_price)"></span>
                                        </div>
                                        <div class="col-1 text-end">
                                            <button type="button" class="btn btn-sm btn-outline-danger border-0" @click="removeItem(index)" x-show="items.length > 1">
                                                <i class="icofont-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </template>
                                <button type="button" class="btn btn-sm btn-outline-primary" @click="addItem()">
                                    <i class="icofont-plus me-1"></i> Add line
                                </button>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Discount</label>
                                    <input type="number" step="0.01" min="0" class="form-control" name="discount" x-model.number="discount" placeholder="0.00">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Tax rate %</label>
                                    <input type="number" step="0.01" min="0" max="100" class="form-control" name="tax_rate" x-model.number="taxRate" placeholder="e.g. 20">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Currency</label>
                                    <select class="form-select" name="currency" x-model="currency">
                                        @foreach (['MAD', 'USD', 'EUR', 'GBP', 'CHF', 'CAD', 'AUD', 'JPY', 'CNY', 'AED', 'SAR', 'TND', 'DZD', 'EGP'] as $code)
                                            <option value="{{ $code }}">{{ $code }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            @error('items') <div class="text-danger small mt-1">{{ $message }}</div> @enderror

                            <div class="d-flex justify-content-between mt-4">
                                <button type="button" class="btn btn-light border" @click="step = 2"><i class="icofont-arrow-left me-1"></i> Back</button>
                                <button type="button" class="btn btn-primary px-4" @click="step = 4">Next <span x-text="step + '/4'"></span> <i class="icofont-arrow-right ms-1"></i></button>
                            </div>
                        </div>

                        {{-- ============ STEP 4: payment info ============ --}}
                        <div class="creator-step" :class="{ active: step === 4 }">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Payable in (method)</label>
                                    <select class="form-select" name="payment_method" x-model="payment.method">
                                        <option value="">—</option>
                                        @foreach (['Bank transfer', 'Cash', 'Card', 'PayPal', 'Crypto (USDT)', 'Crypto (BTC)', 'Crypto (ETH)', 'Other'] as $method)
                                            <option value="{{ $method }}">{{ $method }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Payment terms</label>
                                    <select class="form-select" name="payment_terms" x-model="payment.terms">
                                        <option value="">—</option>
                                        @foreach (['on_receipt' => 'Due on receipt', 'net_7' => 'Net 7', 'net_15' => 'Net 15', 'net_30' => 'Net 30', 'net_60' => 'Net 60'] as $value => $label)
                                            <option value="{{ $value }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Wallet / Account + network or instructions</label>
                                    <textarea class="form-control" rows="3" name="payment_details" x-model="payment.details"
                                              placeholder="e.g. USDT (TRC-20) — TXv9...wallet address, or Bank: Attijariwafa, RIB 007 780 ..."></textarea>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Issue date</label>
                                    <input type="date" class="form-control" name="issue_date" x-model="issueDate" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Due date <span class="text-muted fw-normal">(auto from terms if blank)</span></label>
                                    <input type="date" class="form-control" name="due_date" x-model="dueDate">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Notes</label>
                                    <input type="text" class="form-control" name="notes" x-model="notes" placeholder="Optional note for the client">
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <button type="button" class="btn btn-light border" @click="step = 3"><i class="icofont-arrow-left me-1"></i> Back</button>
                                <button type="submit" class="btn btn-primary px-4 fw-semibold">
                                    <i class="icofont-check-circled me-1"></i> Create Invoice
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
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
                                <span class="d-inline-flex align-items-center justify-content-center fw-bold text-white"
                                      style="width:40px; height:40px; border-radius:10px; background:#e85416; font-size:16px;">
                                    {{ substr(auth()->user()->brandInitials(), 0, 2) ?: 'S' }}
                                </span>
                            @endif
                            <div>
                                <p class="mb-0 fw-bold fs-14" x-text="from.name || '{{ auth()->user()->brand_name ?? auth()->user()->name }}'"></p>
                                <p class="mb-0 text-muted" style="font-size:11px" x-text="from.email || '{{ auth()->user()->email }}'"></p>
                            </div>
                        </div>
                        <div class="text-end">
                            <h5 class="mb-0 fw-bold" style="color:#e85416; letter-spacing:2px;">INVOICE</h5>
                            <p class="mb-0 fw-semibold" x-text="{{ '$nextNumber' }}"></p>
                            <p class="mb-0 text-muted" style="font-size:11px">
                                Issued <span x-text="issueDate || '—'"></span>
                                · Due <span x-text="effectiveDueDate() || '—'"></span>
                            </p>
                        </div>
                    </div>

                    {{-- from / to --}}
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <p class="text-muted mb-1 fw-semibold" style="font-size:10px; letter-spacing:1px;">FROM</p>
                            <p class="mb-0 fw-semibold fs-13" x-text="from.name || '{{ auth()->user()->brand_name ?? auth()->user()->name }}'"></p>
                            <p class="mb-0 text-muted" style="font-size:11px" x-text="from.email || '{{ auth()->user()->email }}'"></p>
                            <p class="mb-0 text-muted" style="font-size:11px" x-text="from.address || '{{ auth()->user()->brand_address }}'"></p>
                            <p class="mb-0 text-muted" style="font-size:11px" x-text="from.taxId || '{{ auth()->user()->tax_id ? 'Tax ID: '.auth()->user()->tax_id : '' }}'"></p>
                        </div>
                        <div class="col-6">
                            <p class="text-muted mb-1 fw-semibold" style="font-size:10px; letter-spacing:1px;">TO</p>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-circle text-white fw-semibold"
                                      style="width:22px; height:22px; font-size:9px; background:#e85416;"
                                      x-text="toInitials()"></span>
                                <p class="mb-0 fw-semibold fs-13" x-text="to.name || 'Select a client'"></p>
                            </div>
                            <p class="mb-0 text-muted" style="font-size:11px" x-text="to.company"></p>
                            <p class="mb-0 text-muted" style="font-size:11px" x-text="to.email"></p>
                            <p class="mb-0 text-muted" style="font-size:11px" x-text="to.addressLine()"></p>
                            <p class="mb-0 text-muted" style="font-size:11px" x-text="to.taxId ? 'Tax ID: ' + to.taxId : ''"></p>
                        </div>
                    </div>

                    {{-- items table --}}
                    <table class="table table-sm mb-2" style="font-size: 12px;">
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
                    <div class="ms-auto" style="width: 240px;">
                        <div class="d-flex justify-content-between py-1" style="font-size:12px;">
                            <span class="text-muted">Subtotal</span>
                            <span class="fw-medium" x-text="fmt(subtotal())"></span>
                        </div>
                        <div class="d-flex justify-content-between py-1" style="font-size:12px;" x-show="discount > 0">
                            <span class="text-muted">Discount</span>
                            <span class="fw-medium text-danger" x-text="'− ' + fmt(discount)"></span>
                        </div>
                        <div class="d-flex justify-content-between py-1" style="font-size:12px;" x-show="taxRate > 0">
                            <span class="text-muted">Tax <span x-text="'(' + taxRate + '%)'"></span></span>
                            <span class="fw-medium" x-text="fmt(taxAmount())"></span>
                        </div>
                        <div class="d-flex justify-content-between py-2 mt-1 rounded px-2" style="font-size:15px; background: rgba(232,84,22,.07);">
                            <span class="fw-bold" style="color:#e85416;">Total</span>
                            <span class="fw-bold" style="color:#e85416;" x-text="currency + ' ' + fmt(total())"></span>
                        </div>
                    </div>

                    {{-- payment section --}}
                    <div class="border rounded-3 p-3 mt-3" style="background:#faf8f5;" x-show="payment.method || payment.details">
                        <p class="mb-1 fw-semibold fs-12" style="color:#e85416;">
                            <i class="icofont-money me-1"></i>Payable in <span x-text="payment.method || '—'"></span>
                        </p>
                        <p class="mb-0 text-muted" style="font-size:11px; white-space: pre-line;" x-text="payment.details"></p>
                    </div>

                    <p class="text-center text-muted mb-0 mt-3" style="font-size:10px;">
                        Powered by <span class="fw-semibold" style="color:#e85416;">STAK</span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function invoiceCreator() {
            return {
                step: 1,
                clientId: '',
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

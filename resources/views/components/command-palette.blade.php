<div
    x-data="{
        open: false,
        query: '',
        results: { clients: [], projects: [], invoices: [], conversations: [] },
        loading: false,
        timer: null,
        search() {
            clearTimeout(this.timer);
            const q = this.query.trim();
            if (q.length === 0) {
                this.results = { clients: [], projects: [], invoices: [], conversations: [] };
                return;
            }
            this.timer = setTimeout(() => {
                this.loading = true;
                fetch('/search?q=' + encodeURIComponent(q), { headers: { 'Accept': 'application/json' } })
                    .then(r => r.json())
                    .then(data => { this.results = data; this.loading = false; });
            }, 200);
        },
    }"
            x-effect="if (open) { $nextTick(() => $refs.paletteInput?.focus()); } else { query = ''; results = { clients: [], projects: [], invoices: [], conversations: [] }; }"
    @keydown.meta.k.window.prevent="open = !open"
    @keydown.ctrl.k.window.prevent="open = !open"
    @keydown.escape.window="open = false"
    @open-command-palette.window="open = true"
>
    {{-- Backdrop --}}
    <div
        x-cloak
        class="modal-backdrop fade"
        :class="open ? 'show d-block' : 'd-none'"
        @click="open = false"
    ></div>

    {{-- Panel --}}
    <div
        x-cloak
        class="modal fade"
        :class="open ? 'show d-block' : 'd-none'"
        tabindex="-1"
        role="dialog"
    >
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-body p-0">
                    <div class="p-3 border-bottom">
                        <div class="d-flex align-items-center gap-2">
                            <i class="icofont-search text-muted fs-5"></i>
                            <input
                                x-ref="paletteInput"
                                type="text"
                                class="form-control border-0 shadow-none fs-6"
                                :placeholder="loading ? 'Searching...' : 'Search clients, projects, invoices...'"
                                x-model="query"
                                @input="search()"
                            />
                        </div>
                    </div>

                    <div class="overflow-auto" style="max-height: 60vh;">
                        <template x-if="loading">
                            <div class="text-center py-4 text-muted">Searching...</div>
                        </template>

                        <template x-for="(items, group) in results" :key="group">
                            <div x-show="items.length" class="py-1">
                                <div class="px-3 py-1 text-uppercase fw-semibold fs-12 text-muted" x-text="group"></div>
                                <template x-for="item in items" :key="item.url">
                                    <a
                                        :href="item.url"
                                        class="d-flex align-items-center gap-3 px-3 py-2 text-decoration-none text-body"
                                        @click="open = false"
                                    >
                                        <span class="d-flex align-items-center justify-content-center thumb-md bg-light rounded-circle text-muted flex-shrink-0">
                                            <i class="fs-6" :class="group === 'Client' ? 'icofont-user' : group === 'Project' ? 'icofont-briefcase' : group === 'Conversation' ? 'icofont-envelope' : 'icofont-bill'"></i>
                                        </span>
                                        <div class="min-w-0">
                                            <div class="fw-medium text-truncate" x-text="item.label"></div>
                                            <div class="text-muted small text-truncate" x-text="item.sub"></div>
                                        </div>
                                    </a>
                                </template>
                            </div>
                        </template>

                        <template x-if="!loading && query.trim() && ! results.clients.length && ! results.projects.length && ! results.invoices.length && ! results.conversations.length">
                            <div class="text-center py-4 text-muted">No results found.</div>
                        </template>
                    </div>
                </div>
                <div class="modal-footer py-2 border-0 justify-content-center">
                    <span class="text-muted small">Type to search · <kbd class="bg-light px-1 rounded">Esc</kbd> close</span>
                </div>
            </div>
        </div>
    </div>
</div>
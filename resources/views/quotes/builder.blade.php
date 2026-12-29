@extends('layouts.app')

@section('title', ($draftQuote ? $draftQuote->draft_no : 'New QuickQuote') . ' — CBVH QuickQuote')

@push('head')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
@endpush

@section('content')
<div id="quickquote-app" class="space-y-6">
    <!-- Top Header & Status Bar -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5">
                <a href="{{ route('quotes.index') }}" class="text-xs text-stone-500 hover:text-stone-800">&larr; Back</a>
                <h1 class="text-2xl font-semibold text-stone-900" id="header-title">
                    {{ $draftQuote ? $draftQuote->draft_no : 'New Showroom QuickQuote' }}
                </h1>
                <span id="status-badge" class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ ($draftQuote && $draftQuote->status === 'synced') ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                    {{ ($draftQuote && $draftQuote->status === 'synced') ? 'Synced to BC: ' . $draftQuote->bc_quote_no : 'Local Draft (Not in BC)' }}
                </span>
            </div>
            <p class="text-xs text-stone-500 mt-1">
                Scan a jewelry QR tag or search live from Business Central. Internal cost is hidden on the A4 customer printout.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <!-- Staff-Only Cost Toggle -->
            <button type="button" id="toggle-cost-btn" onclick="toggleCostVisibility()"
                    class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-stone-300 bg-white hover:bg-stone-50 text-xs font-medium text-stone-700 transition">
                <span id="cost-toggle-label">Show Staff Cost</span>
            </button>

            <!-- Hide Item Price Toggle -->
            <button type="button" id="toggle-item-price-btn" onclick="toggleItemPriceVisibility()"
                    class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-stone-300 bg-white hover:bg-stone-50 text-xs font-medium text-stone-700 transition">
                <span id="item-price-toggle-label">Hide Item Price</span>
            </button>

            <!-- Show BOM Price Toggle -->
            <button type="button" id="toggle-bom-price-btn" onclick="toggleBomPriceVisibility()"
                    class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-stone-300 bg-white hover:bg-stone-50 text-xs font-medium text-stone-700 transition">
                <span id="bom-price-toggle-label">Show BOM Price</span>
            </button>

            <button type="button" id="save-draft-btn" onclick="saveDraft()"
                    class="px-4 py-2 rounded-lg bg-stone-900 hover:bg-stone-800 text-white text-sm font-medium shadow-sm transition">
                Save Local Draft
            </button>

            <button type="button" id="refresh-prices-btn" onclick="refreshDraftPrices()"
                    class="px-3 py-2 rounded-lg border border-stone-300 bg-white hover:bg-stone-50 text-xs font-medium text-stone-700 transition {{ ($draftQuote && $draftQuote->status === 'draft') ? '' : 'hidden' }}">
                Refresh BC Prices
            </button>

            <a id="print-btn" href="{{ $draftQuote ? route('quotes.pdf', ['draftQuote' => $draftQuote, 'theme' => 'modern']) : '#' }}" target="_blank"
               class="px-3.5 py-2 rounded-lg border border-stone-300 bg-white text-stone-800 hover:bg-stone-50 text-sm font-medium transition {{ $draftQuote ? '' : 'opacity-40 pointer-events-none' }}">
                PDF (Modern)
            </a>

            <a id="print-classic-btn" href="{{ $draftQuote ? route('quotes.pdf', ['draftQuote' => $draftQuote, 'theme' => 'classic']) : '#' }}" target="_blank"
               class="px-3.5 py-2 rounded-lg border border-gold-600 bg-gold-50 text-gold-700 hover:bg-gold-100 text-sm font-medium transition {{ $draftQuote ? '' : 'opacity-40 pointer-events-none' }}">
                PDF (Classic)
            </a>

            <button type="button" id="sync-bc-btn" onclick="syncToBc()"
                    class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium shadow-sm transition disabled:opacity-50 disabled:cursor-not-allowed">
                {{ ($draftQuote && $draftQuote->status === 'synced') ? 'Synced: ' . $draftQuote->bc_quote_no : 'Sync to BC Sales Quote' }}
            </button>

            @if($draftQuote && $draftQuote->status === 'draft')
                <form method="POST" action="{{ route('quotes.destroy', $draftQuote) }}" class="inline"
                      onsubmit="return confirm('Delete draft {{ $draftQuote->draft_no }}?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3 py-2 rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50 text-sm font-medium transition">
                        Delete Draft
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- Floating Toast Alert -->
    <div id="alert-box" class="hidden fixed bottom-5 right-5 z-50 max-w-md rounded-xl px-4 py-3 text-sm font-medium border shadow-lg flex items-center gap-3">
        <span id="alert-text" class="flex-1"></span>
        <button type="button" onclick="hideAlert()" class="text-current opacity-60 hover:opacity-100 text-base leading-none">&times;</button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Left Column: QR Scanner + Item Search + Customer -->
        <div class="lg:col-span-5 space-y-5">
            <!-- QR / Item Scan Card -->
            <div class="bg-white rounded-xl border border-stone-200 shadow-sm p-5 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-sm font-semibold uppercase tracking-wider text-stone-700">1. Scan QR or Search BC Item</h2>
                    <button type="button" id="camera-btn" onclick="toggleCamera()"
                            class="px-3 py-1.5 rounded-lg bg-gold-50 hover:bg-gold-100 text-gold-700 border border-gold-200 text-xs font-semibold transition">
                        Open Camera QR
                    </button>
                </div>

                <!-- Camera Scanner Container -->
                <div id="qr-reader-wrap" class="hidden rounded-lg overflow-hidden border border-stone-200 bg-stone-950 p-2">
                    <div id="qr-reader" class="w-full"></div>
                    <p class="text-[11px] text-stone-400 text-center mt-1.5">Point camera at the jewelry QR code tag</p>
                </div>

                <!-- Instant Scan / USB Barcode Input -->
                <div>
                    <label class="block text-xs font-medium text-stone-600 mb-1">Exact Item No. / QR Scan (Press Enter)</label>
                    <div class="flex gap-2">
                        <input id="scan-input" type="text" placeholder="e.g. TS251037NL"
                               class="flex-1 rounded-lg border border-stone-300 px-3 py-2 text-sm font-mono uppercase focus:border-gold-600 focus:ring-2 focus:ring-gold-100 outline-none"
                               onkeydown="if(event.key==='Enter'){ event.preventDefault(); lookupExactItem(); }">
                        <button type="button" onclick="lookupExactItem()"
                                class="px-4 py-2 rounded-lg bg-stone-900 hover:bg-stone-800 text-white text-sm font-medium">
                            Add
                        </button>
                    </div>
                </div>

                <!-- Live Search Input -->
                <div class="relative">
                    <label class="block text-xs font-medium text-stone-600 mb-1">Or Search BC Items by Name / Code</label>
                    <div class="flex gap-2">
                        <input id="item-search-input" type="text" placeholder="Type at least 2 characters (e.g. Necklace, TS251...)"
                               class="flex-1 rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-gold-600 outline-none"
                               onkeydown="if(event.key==='Enter'){ event.preventDefault(); runItemSearch(); }">
                        <button type="button" onclick="runItemSearch()"
                                class="px-4 py-2 rounded-lg bg-stone-100 hover:bg-stone-200 border border-stone-300 text-stone-800 text-sm font-medium transition">
                            Search
                        </button>
                    </div>
                    <div id="item-search-results" class="hidden mt-1.5 max-h-64 overflow-y-auto rounded-lg border border-stone-200 bg-white shadow-lg divide-y divide-stone-100"></div>
                </div>
            </div>

            <!-- Customer & Order Info Card -->
            <div class="bg-white rounded-xl border border-stone-200 shadow-sm p-5 space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-sm font-semibold uppercase tracking-wider text-stone-700">2. Customer Details</h2>
                    <span id="cust-link-badge" class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800">
                        Not linked to BC
                    </span>
                </div>

                <div class="relative">
                    <label class="block text-xs font-medium text-stone-600 mb-1">Search BC Customer (Required only when Syncing to BC)</label>
                    <div class="flex gap-2">
                        <input id="cust-search-input" type="text" placeholder="Search by Name, Phone, or Customer No..."
                               class="flex-1 rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-gold-600 outline-none"
                               onkeydown="if(event.key==='Enter'){ event.preventDefault(); runCustomerSearch(); }">
                        <button type="button" onclick="runCustomerSearch()"
                                class="px-4 py-2 rounded-lg bg-stone-100 hover:bg-stone-200 border border-stone-300 text-stone-800 text-sm font-medium transition">
                            Search
                        </button>
                    </div>
                    <div id="cust-search-results" class="hidden mt-1.5 max-h-56 overflow-y-auto rounded-lg border border-stone-200 bg-white shadow-lg divide-y divide-stone-100"></div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-semibold uppercase text-stone-500 mb-1">BC Customer No.</label>
                        <input id="customer_no" type="text" placeholder="Optional for draft" readonly
                               class="w-full rounded-lg border border-stone-200 bg-stone-50 px-3 py-2 text-sm font-mono text-stone-700">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold uppercase text-stone-500 mb-1">Phone</label>
                        <input id="customer_phone" type="text" placeholder="Phone number"
                               class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-semibold uppercase text-stone-500 mb-1">Customer Name</label>
                    <input id="customer_name" type="text" placeholder="Walk-in Customer"
                           class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                    <div id="cust-quick-actions" class="mt-2 flex flex-wrap items-center gap-2">
                        <button type="button" onclick="searchFromCustomerName()"
                                class="px-2.5 py-1 rounded-md bg-stone-100 hover:bg-stone-200 text-stone-700 text-xs font-medium transition">
                            Search this name in BC
                        </button>
                        <button type="button" id="create-bc-cust-btn" onclick="createCustomerInBc()"
                                class="px-2.5 py-1 rounded-md bg-gold-50 hover:bg-gold-100 text-gold-700 border border-gold-200 text-xs font-medium transition">
                            + Create New Customer in BC
                        </button>
                    </div>
                </div>

                <label class="flex items-center gap-2.5 p-3 rounded-lg bg-stone-50 border border-stone-200 cursor-pointer">
                    <input id="is_custom_order" type="checkbox" class="rounded border-stone-300 text-gold-600">
                    <div class="text-xs">
                        <div class="font-semibold text-stone-800">Custom / Production Order</div>
                        <div class="text-stone-500">Flag for production team to extend with Resource/Service lines (SRV...) in BC</div>
                    </div>
                </label>

                <div>
                    <label class="block text-[11px] font-semibold uppercase text-stone-500 mb-1">Showroom / Quote Notes</label>
                    <textarea id="notes" rows="2" placeholder="Ring size, engraving request, delivery note..."
                              class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-gold-600 outline-none"></textarea>
                </div>
            </div>
        </div>

        <!-- Right Column: Draft Quote Line Items -->
        <div class="lg:col-span-7">
            <div class="bg-white rounded-xl border border-stone-200 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-stone-200 flex items-center justify-between">
                    <h2 class="text-sm font-semibold uppercase tracking-wider text-stone-700">3. Quoted Jewelry Items</h2>
                    <span class="text-xs text-stone-500" id="item-count-label">0 items</span>
                </div>

                <div id="items-container" class="divide-y divide-stone-100">
                    <!-- Rendered by JS -->
                </div>

                <!-- Totals Footer -->
                <div class="bg-stone-50 px-5 py-4 border-t border-stone-200 space-y-2">
                    <div id="customer-total-row" class="flex items-center justify-between text-base font-bold text-stone-900">
                        <span>Customer Total (USD)</span>
                        <span id="grand-total">$0.00</span>
                    </div>
                    <div id="bom-total-row" class="hidden flex items-center justify-between text-sm font-semibold text-gold-700">
                        <span>BOM Materials Total (USD)</span>
                        <span id="bom-grand-total">$0.00</span>
                    </div>
                    <div id="staff-cost-summary" class="hidden pt-2 border-t border-stone-200 flex items-center justify-between text-xs text-stone-600">
                        <span>Staff Internal Cost: <strong id="total-cost" class="text-stone-800">$0.00</strong></span>
                        <span>Est. Gross Margin: <strong id="total-margin" class="text-emerald-700">0%</strong></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const CSRF = document.querySelector('meta[name="csrf-token"]').content;
    const ROUTES = {
        findItem: @json(route('api.bc.items.find')),
        searchItems: @json(route('api.bc.items.search')),
        searchCustomers: @json(route('api.bc.customers.search')),
        createCustomer: @json(route('api.bc.customers.create')),
        store: @json(route('quotes.store')),
        baseQuotes: @json(url('/quotes')),
    };

    let state = @json($initialData);
    let showCost = false;
    let hideItemPrice = false;
    let showBomPrice = false;
    let html5QrCode = null;
    let cameraOpen = false;

    // Initialize form fields from state
    document.getElementById('customer_no').value = state.customer_no || '';
    document.getElementById('customer_name').value = state.customer_name || '';
    document.getElementById('customer_phone').value = state.customer_phone || '';
    document.getElementById('is_custom_order').checked = !!state.is_custom_order;
    document.getElementById('notes').value = state.notes || '';

    function money(val) {
        return '$' + Number(val || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    let alertTimer = null;

    function hideAlert() {
        clearTimeout(alertTimer);
        document.getElementById('alert-box').classList.add('hidden');
    }

    function showAlert(msg, type = 'info') {
        clearTimeout(alertTimer);
        const box = document.getElementById('alert-box');
        const text = document.getElementById('alert-text');
        box.className = 'fixed bottom-5 right-5 z-50 max-w-md rounded-xl px-4 py-3 text-sm font-medium border shadow-lg flex items-center gap-3 ';
        if (type === 'success') box.className += 'bg-emerald-50 border-emerald-200 text-emerald-800';
        else if (type === 'error') box.className += 'bg-rose-50 border-rose-200 text-rose-800';
        else box.className += 'bg-amber-50 border-amber-200 text-amber-800';
        text.textContent = msg;
        box.classList.remove('hidden');
        alertTimer = setTimeout(() => box.classList.add('hidden'), type === 'error' ? 6000 : 3500);
    }

    function toggleCostVisibility() {
        showCost = !showCost;
        document.getElementById('cost-toggle-label').textContent = showCost ? 'Hide Staff Cost' : 'Show Staff Cost';
        document.getElementById('staff-cost-summary').classList.toggle('hidden', !showCost);
        renderItems();
    }

    function toggleItemPriceVisibility() {
        hideItemPrice = !hideItemPrice;
        const btn = document.getElementById('toggle-item-price-btn');
        document.getElementById('item-price-toggle-label').textContent = hideItemPrice ? 'Item Price: Hidden' : 'Hide Item Price';
        btn.className = hideItemPrice
            ? 'inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-amber-400 bg-amber-50 text-xs font-semibold text-amber-800 transition'
            : 'inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-stone-300 bg-white hover:bg-stone-50 text-xs font-medium text-stone-700 transition';
        document.getElementById('customer-total-row').classList.toggle('hidden', hideItemPrice);
        updatePdfLinks();
        renderItems();
    }

    function toggleBomPriceVisibility() {
        showBomPrice = !showBomPrice;
        const btn = document.getElementById('toggle-bom-price-btn');
        document.getElementById('bom-price-toggle-label').textContent = showBomPrice ? 'BOM Price: Shown' : 'Show BOM Price';
        btn.className = showBomPrice
            ? 'inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-gold-500 bg-gold-50 text-xs font-semibold text-gold-700 transition'
            : 'inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-stone-300 bg-white hover:bg-stone-50 text-xs font-medium text-stone-700 transition';
        document.getElementById('bom-total-row').classList.toggle('hidden', !showBomPrice);
        updatePdfLinks();
        renderItems();
    }

    function updatePdfLinks() {
        if (!state.id) return;
        const params = new URLSearchParams();
        if (hideItemPrice) params.set('hide_price', '1');
        if (showBomPrice) params.set('show_bom_price', '1');

        const basePdf = `${ROUTES.baseQuotes}/${state.id}/pdf`;
        const pModern = new URLSearchParams(params);
        pModern.set('theme', 'modern');
        document.getElementById('print-btn').href = `${basePdf}?${pModern.toString()}`;

        const pClassic = new URLSearchParams(params);
        pClassic.set('theme', 'classic');
        document.getElementById('print-classic-btn').href = `${basePdf}?${pClassic.toString()}`;
    }

    async function toggleCamera() {
        const wrap = document.getElementById('qr-reader-wrap');
        const btn = document.getElementById('camera-btn');

        if (cameraOpen) {
            if (html5QrCode) {
                try { await html5QrCode.stop(); } catch (e) {}
            }
            wrap.classList.add('hidden');
            btn.textContent = 'Open Camera QR';
            cameraOpen = false;
            return;
        }

        wrap.classList.remove('hidden');
        btn.textContent = 'Close Camera';
        cameraOpen = true;

        html5QrCode = new Html5Qrcode('qr-reader');
        try {
            await html5QrCode.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: { width: 220, height: 220 } },
                async (decodedText) => {
                    document.getElementById('scan-input').value = decodedText.trim();
                    await toggleCamera();
                    await lookupExactItem();
                }
            );
        } catch (err) {
            showAlert('Camera unavailable on this device/browser. You can still type or use a USB QR scanner.', 'error');
            wrap.classList.add('hidden');
            btn.textContent = 'Open Camera QR';
            cameraOpen = false;
        }
    }

    async function lookupExactItem() {
        const input = document.getElementById('scan-input');
        const code = input.value.trim();
        if (!code) return;

        showAlert(`Looking up ${code} in Business Central...`, 'info');
        try {
            const res = await fetch(`${ROUTES.findItem}?code=${encodeURIComponent(code)}`);
            const data = await res.json();
            if (!res.ok) {
                showAlert(data.message || 'Item not found.', 'error');
                return;
            }
            addItemToQuote(data.item);
            input.value = '';
            showAlert(`Added ${data.item.item_no} (${money(data.item.unit_price)}) from live BC.`, 'success');
        } catch (e) {
            showAlert('Network error contacting Business Central.', 'error');
        }
    }

    async function runItemSearch() {
        const q = document.getElementById('item-search-input').value.trim();
        const box = document.getElementById('item-search-results');
        if (q.length < 2) {
            box.innerHTML = '<div class="p-3 text-xs text-stone-400">Type at least 2 characters to search BC items.</div>';
            box.classList.remove('hidden');
            return;
        }
        box.innerHTML = '<div class="p-3 text-xs text-stone-500">Searching Business Central...</div>';
        box.classList.remove('hidden');
        try {
            const res = await fetch(`${ROUTES.searchItems}?q=${encodeURIComponent(q)}`);
            const data = await res.json();
            if (!res.ok || !data.items || data.items.length === 0) {
                box.innerHTML = '<div class="p-3 text-xs text-stone-400">No matching BC items found.</div>';
                box.classList.remove('hidden');
                return;
            }
            box.innerHTML = data.items.map((item) => `
                <button type="button" onclick='selectSearchedItem(${JSON.stringify(item).replace(/'/g, "&#39;")})'
                        class="w-full text-left px-3 py-2.5 hover:bg-gold-50 flex items-center justify-between gap-2">
                    <div>
                        <div class="font-mono text-xs font-bold text-stone-900">${escapeHtml(item.item_no)}</div>
                        <div class="text-xs text-stone-600 line-clamp-1">${escapeHtml(item.description)}</div>
                    </div>
                    <div class="text-right shrink-0">
                        <div class="text-xs font-semibold text-stone-900">${money(item.unit_price)}</div>
                        <div class="text-[10px] text-stone-400">${escapeHtml(item.item_category || 'ITEM')}</div>
                    </div>
                </button>
            `).join('');
            box.classList.remove('hidden');
        } catch (e) {
            box.innerHTML = '<div class="p-3 text-xs text-rose-600">Error contacting Business Central.</div>';
            box.classList.remove('hidden');
        }
    }

    async function selectSearchedItem(item) {
        document.getElementById('item-search-results').classList.add('hidden');
        document.getElementById('item-search-input').value = '';
        if (item.has_assembly_bom) {
            try {
                const res = await fetch(`${ROUTES.findItem}?code=${encodeURIComponent(item.item_no)}`);
                const data = await res.json();
                if (res.ok && data.item) {
                    item = data.item;
                }
            } catch (e) {}
        }
        addItemToQuote(item);
        showAlert(`Added ${item.item_no} to draft quote.`, 'success');
    }

    async function runCustomerSearch() {
        const q = document.getElementById('cust-search-input').value.trim();
        const box = document.getElementById('cust-search-results');
        if (q.length < 2) {
            box.innerHTML = '<div class="p-3 text-xs text-stone-400">Type at least 2 characters to search BC customers.</div>';
            box.classList.remove('hidden');
            return;
        }
        box.innerHTML = '<div class="p-3 text-xs text-stone-500">Searching Business Central...</div>';
        box.classList.remove('hidden');
        try {
            const res = await fetch(`${ROUTES.searchCustomers}?q=${encodeURIComponent(q)}`);
            const data = await res.json();
            if (!res.ok || !data.customers || data.customers.length === 0) {
                box.innerHTML = '<div class="p-3 text-xs text-stone-400">No matching BC customers found.</div>';
                box.classList.remove('hidden');
                return;
            }
            box.innerHTML = data.customers.map(c => `
                <button type="button" onclick='selectCustomer(${JSON.stringify(c).replace(/'/g, "&#39;")})'
                        class="w-full text-left px-3 py-2 hover:bg-gold-50">
                    <div class="flex justify-between text-xs">
                        <span class="font-semibold text-stone-900">${escapeHtml(c.name)}</span>
                        <span class="font-mono text-stone-500">${escapeHtml(c.customer_no)}</span>
                    </div>
                    <div class="text-[11px] text-stone-400">${escapeHtml(c.phone || 'No phone')}</div>
                </button>
            `).join('');
            box.classList.remove('hidden');
        } catch (e) {
            box.innerHTML = '<div class="p-3 text-xs text-rose-600">Error contacting Business Central.</div>';
            box.classList.remove('hidden');
        }
    }

    function selectCustomer(c) {
        document.getElementById('customer_no').value = c.customer_no || '';
        document.getElementById('customer_name').value = c.name || '';
        document.getElementById('customer_phone').value = c.phone || '';
        document.getElementById('cust-search-results').classList.add('hidden');
        document.getElementById('cust-search-input').value = '';
        updateCustomerBadge();
    }

    function updateCustomerBadge() {
        const custNo = document.getElementById('customer_no').value.trim();
        const badge = document.getElementById('cust-link-badge');
        const quickActions = document.getElementById('cust-quick-actions');
        if (custNo) {
            badge.className = 'px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800';
            badge.textContent = `✓ Linked: ${custNo}`;
            quickActions.classList.add('hidden');
        } else {
            badge.className = 'px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800';
            badge.textContent = 'Not linked to BC';
            quickActions.classList.remove('hidden');
        }
    }

    function searchFromCustomerName() {
        const name = document.getElementById('customer_name').value.trim();
        if (name.length < 2) {
            showAlert('Type at least 2 characters in Customer Name first.', 'error');
            return;
        }
        document.getElementById('cust-search-input').value = name;
        runCustomerSearch();
    }

    async function createCustomerInBc() {
        const name = document.getElementById('customer_name').value.trim();
        const phone = document.getElementById('customer_phone').value.trim();
        if (!name) {
            showAlert('Enter a Customer Name before creating in BC.', 'error');
            return;
        }

        const btn = document.getElementById('create-bc-cust-btn');
        btn.disabled = true;
        btn.textContent = 'Creating in BC...';

        try {
            const res = await fetch(ROUTES.createCustomer, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF,
                },
                body: JSON.stringify({ name, phone: phone || null }),
            });
            const data = await res.json();
            if (!res.ok) {
                showAlert(data.message || 'Could not create customer in BC.', 'error');
                return;
            }
            selectCustomer(data.customer);
            showAlert(data.message, 'success');
        } catch (e) {
            showAlert('Network error creating customer in BC.', 'error');
        } finally {
            btn.disabled = false;
            btn.textContent = '+ Create New Customer in BC';
        }
    }

    function addItemToQuote(item) {
        if (state.status === 'synced') {
            showAlert('This quote is already synced to BC and locked.', 'error');
            return;
        }
        const existing = state.items.find(i => i.item_no === item.item_no);
        if (existing) {
            existing.quantity = Number(existing.quantity) + 1;
        } else {
            state.items.push({
                item_no: item.item_no,
                description: item.description,
                material_specs: item.material_specs || '',
                remark: item.remark || '',
                item_category: item.item_category || '',
                unit_of_measure: item.unit_of_measure || 'PCS',
                quantity: 1,
                unit_price: Number(item.unit_price || 0),
                unit_cost: Number(item.unit_cost || 0),
                last_direct_cost: Number(item.last_direct_cost || 0),
                inventory: Number(item.inventory || 0),
                has_assembly_bom: !!item.has_assembly_bom,
                bom_components: Array.isArray(item.bom_components) ? item.bom_components : [],
            });
        }
        renderItems();
    }

    function removeItem(idx) {
        if (state.status === 'synced') return;
        state.items.splice(idx, 1);
        renderItems();
    }

    function updateItemField(idx, field, value) {
        if (state.status === 'synced') return;
        if (field === 'quantity' || field === 'unit_price') {
            state.items[idx][field] = Math.max(0, Number(value || 0));
        } else {
            state.items[idx][field] = value;
        }
        renderTotals();
    }

    function addBomRow(itemIdx) {
        if (state.status === 'synced') return;
        if (!Array.isArray(state.items[itemIdx].bom_components)) {
            state.items[itemIdx].bom_components = [];
        }
        state.items[itemIdx].bom_components.push({
            type: 'Item',
            no: '',
            description: '',
            remark: '',
            quantity_per: 1,
            uom: 'PCS',
            unit_price: 0,
        });
        renderItems();
    }

    function updateBomField(itemIdx, bomIdx, field, value) {
        if (state.status === 'synced') return;
        const row = state.items[itemIdx]?.bom_components?.[bomIdx];
        if (!row) return;
        row[field] = (field === 'quantity_per' || field === 'unit_price') ? Math.max(0, Number(value || 0)) : value;
        renderTotals();
    }

    function removeBomRow(itemIdx, bomIdx) {
        if (state.status === 'synced') return;
        state.items[itemIdx].bom_components.splice(bomIdx, 1);
        renderItems();
    }

    function toggleBomEdit(itemIdx) {
        if (state.status === 'synced') return;
        state.items[itemIdx]._editingBom = !state.items[itemIdx]._editingBom;
        if (state.items[itemIdx]._editingBom) {
            state.items[itemIdx]._bomMinimized = false;
        }
        renderItems();
    }

    function toggleBomMinimize(itemIdx) {
        const currentlyMinimized = state.items[itemIdx]._bomMinimized !== false;
        state.items[itemIdx]._bomMinimized = !currentlyMinimized;
        renderItems();
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;').replace(/'/g, '&#039;');
    }

    function renderItems() {
        const container = document.getElementById('items-container');
        const locked = state.status === 'synced';
        document.getElementById('item-count-label').textContent = `${state.items.length} item(s)`;

        if (state.items.length === 0) {
            container.innerHTML = `
                <div class="p-10 text-center text-stone-400 text-sm">
                    Scan a QR tag or enter <span class="font-mono font-semibold text-stone-600">TS251037NL</span> on the left to add jewelry items.
                </div>`;
            renderTotals();
            return;
        }

        container.innerHTML = state.items.map((item, idx) => {
            const effCost = Number(item.unit_cost) > 0 ? Number(item.unit_cost) : Number(item.last_direct_cost);
            const margin = (Number(item.unit_price) > 0 && effCost > 0)
                ? (((Number(item.unit_price) - effCost) / Number(item.unit_price)) * 100).toFixed(1)
                : '0.0';
            const lineTotal = Number(item.quantity) * Number(item.unit_price);

            const isEditingBom = !locked && !!item._editingBom;
            const isBomMinimized = item._bomMinimized !== false;
            const bomList = item.bom_components || [];

            return `
            <div class="p-4 space-y-3">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-xs font-bold px-2 py-0.5 rounded bg-stone-100 text-stone-800">${escapeHtml(item.item_no)}</span>
                            <span class="text-[11px] text-stone-400">${escapeHtml(item.item_category || '')} · ${escapeHtml(item.unit_of_measure || 'PCS')}</span>
                        </div>
                        <div class="font-medium text-stone-900 mt-1 text-sm">${escapeHtml(item.description)}</div>
                    </div>
                    ${locked ? '' : `<button type="button" onclick="removeItem(${idx})" class="text-xs text-rose-600 hover:underline shrink-0">Remove</button>`}
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                    <div class="sm:col-span-8">
                        <label class="block text-[10px] font-semibold uppercase tracking-wider text-stone-400 mb-1">Material &amp; Specs (Shown on Customer PDF)</label>
                        <input type="text" value="${escapeHtml(item.material_specs)}" ${locked ? 'disabled' : ''}
                               oninput="updateItemField(${idx}, 'material_specs', this.value)"
                               placeholder="e.g. 18K White Gold, 12.5g, Diamond 1ly9 D-E-F..."
                               class="w-full rounded-lg border border-stone-200 px-3 py-1.5 text-xs focus:border-gold-600 outline-none disabled:bg-stone-50">
                    </div>
                    <div class="sm:col-span-4">
                        <label class="block text-[10px] font-semibold uppercase tracking-wider text-stone-400 mb-1">Remark 1 (Classic PDF)</label>
                        <input type="text" value="${escapeHtml(item.remark || '')}" ${locked ? 'disabled' : ''}
                               oninput="updateItemField(${idx}, 'remark', this.value)"
                               placeholder="Optional (e.g. T123)"
                               maxlength="100"
                               class="w-full rounded-lg border border-stone-200 px-3 py-1.5 text-xs font-mono focus:border-gold-600 outline-none disabled:bg-stone-50">
                    </div>
                </div>

                <div class="grid ${hideItemPrice ? 'grid-cols-1 max-w-[120px]' : 'grid-cols-3'} gap-3 items-end">
                    <div>
                        <label class="block text-[10px] font-semibold uppercase text-stone-400 mb-1">Qty</label>
                        <input type="number" step="1" min="1" value="${item.quantity}" ${locked ? 'disabled' : ''}
                               onchange="updateItemField(${idx}, 'quantity', this.value); renderItems();"
                               class="w-full rounded-lg border border-stone-300 px-2.5 py-1.5 text-sm font-mono">
                    </div>
                    ${hideItemPrice ? '' : `
                    <div>
                        <label class="block text-[10px] font-semibold uppercase text-stone-400 mb-1">Unit Price (USD)</label>
                        <input type="number" step="0.01" min="0" value="${item.unit_price}" ${locked ? 'disabled' : ''}
                               onchange="updateItemField(${idx}, 'unit_price', this.value); renderItems();"
                               class="w-full rounded-lg border border-stone-300 px-2.5 py-1.5 text-sm font-mono">
                    </div>
                    <div class="text-right">
                        <div class="text-[10px] font-semibold uppercase text-stone-400">Subtotal</div>
                        <div class="text-sm font-bold text-stone-900">${money(lineTotal)}</div>
                    </div>`}
                </div>

                <div class="rounded-lg bg-stone-50 border border-stone-200 p-3 space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-1.5">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-stone-500">
                                Assembly BOM / Materials (${bomList.length})
                            </span>
                            ${isEditingBom ? `<span class="text-[10px] text-amber-700">· Editing local A4 display only</span>` : ''}
                        </div>
                        <div class="flex items-center gap-2">
                            ${(locked || !isEditingBom) ? '' : `<button type="button" onclick="addBomRow(${idx})" class="text-[11px] font-semibold text-gold-700 hover:underline">+ Add Line</button>`}
                            ${locked ? '' : `
                            <button type="button" onclick="toggleBomEdit(${idx})" class="px-2 py-0.5 rounded border border-stone-300 bg-white hover:bg-stone-100 text-[11px] font-medium text-stone-700 transition">
                                ${isEditingBom ? 'Done' : 'Edit BOM'}
                            </button>`}
                            <button type="button" onclick="toggleBomMinimize(${idx})" class="px-2 py-0.5 rounded border border-stone-200 bg-white hover:bg-stone-100 text-[11px] font-medium text-stone-600 transition">
                                ${isBomMinimized ? 'Show' : 'Minimize'}
                            </button>
                        </div>
                    </div>
                    ${isBomMinimized ? '' : (bomList.length > 0 ? (isEditingBom ? `
                    <div class="space-y-1.5">
                        ${bomList.map((b, bIdx) => `
                            <div class="grid grid-cols-12 gap-1.5 items-center">
                                <input type="text" value="${escapeHtml(b.no || '')}" placeholder="Code"
                                       oninput="updateBomField(${idx}, ${bIdx}, 'no', this.value)"
                                       class="col-span-2 rounded border border-stone-200 bg-white px-2 py-1 text-[11px] font-mono">
                                <input type="text" value="${escapeHtml(b.description || '')}" placeholder="Material / Stone description"
                                       oninput="updateBomField(${idx}, ${bIdx}, 'description', this.value)"
                                       class="${showBomPrice ? 'col-span-3' : 'col-span-4'} rounded border border-stone-200 bg-white px-2 py-1 text-[11px]">
                                <input type="text" value="${escapeHtml(b.remark || '')}" placeholder="Remark 1"
                                       oninput="updateBomField(${idx}, ${bIdx}, 'remark', this.value)"
                                       class="${showBomPrice ? 'col-span-1' : 'col-span-2'} rounded border border-stone-200 bg-white px-1.5 py-1 text-[11px] font-mono">
                                <input type="number" step="0.01" min="0" value="${Number(b.quantity_per || 0)}"
                                       oninput="updateBomField(${idx}, ${bIdx}, 'quantity_per', this.value)"
                                       class="col-span-2 rounded border border-stone-200 bg-white px-2 py-1 text-[11px] font-mono text-right">
                                <input type="text" value="${escapeHtml(b.uom || '')}" placeholder="UOM"
                                       oninput="updateBomField(${idx}, ${bIdx}, 'uom', this.value)"
                                       class="col-span-1 rounded border border-stone-200 bg-white px-1 py-1 text-[11px] font-mono text-center">
                                ${showBomPrice ? `
                                <input type="number" step="0.01" min="0" value="${Number(b.unit_price || 0)}" placeholder="Price"
                                       oninput="updateBomField(${idx}, ${bIdx}, 'unit_price', this.value)"
                                       class="col-span-2 rounded border border-stone-200 bg-white px-2 py-1 text-[11px] font-mono text-right">` : ''}
                                <button type="button" onclick="removeBomRow(${idx}, ${bIdx})" class="col-span-1 text-center text-rose-500 hover:text-rose-700 text-xs font-bold" title="Remove line">&times;</button>
                            </div>
                        `).join('')}
                    </div>` : `
                    <div class="divide-y divide-stone-200/70">
                        ${bomList.map(b => {
                            const bPrice = Number(b.unit_price || 0);
                            const bTotal = Number(b.quantity_per || 0) * bPrice;
                            return `
                            <div class="py-1 flex items-center justify-between text-xs gap-2">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="font-mono text-[11px] font-semibold text-stone-700 shrink-0">${escapeHtml(b.no || '')}</span>
                                    <span class="text-stone-600 truncate">${escapeHtml(b.description || '')}</span>
                                    ${b.remark ? `<span class="px-1.5 py-0.5 rounded bg-amber-100 text-amber-800 font-mono text-[10px] shrink-0">${escapeHtml(b.remark)}</span>` : ''}
                                </div>
                                <div class="flex items-center gap-3 shrink-0 font-mono text-[11px]">
                                    <span class="text-stone-700">${Number(b.quantity_per || 0)} ${escapeHtml(b.uom || '')}</span>
                                    ${showBomPrice ? `<span class="text-gold-700 font-semibold">${money(bPrice)} (${money(bTotal)})</span>` : ''}
                                </div>
                            </div>`;
                        }).join('')}
                    </div>`) : `<div class="text-[11px] text-stone-400">No BOM lines. Click "Edit BOM" to add custom material specs for the A4 sheet.</div>`)}
                </div>

                ${showCost ? `
                <div class="rounded-lg bg-amber-50/70 border border-amber-200/70 px-3 py-2 flex flex-wrap items-center justify-between gap-2 text-xs text-amber-900">
                    <span>Unit Cost: <strong class="font-mono">${money(item.unit_cost)}</strong></span>
                    <span>Last Direct Cost: <strong class="font-mono">${money(item.last_direct_cost)}</strong></span>
                    <span>Margin: <strong class="text-emerald-700">${margin}%</strong></span>
                </div>` : ''}
            </div>`;
        }).join('');

        renderTotals();
    }

    function renderTotals() {
        let total = 0;
        let cost = 0;
        let bomTotal = 0;
        for (const i of state.items) {
            const qty = Number(i.quantity || 0);
            total += qty * Number(i.unit_price || 0);
            const effCost = Number(i.unit_cost) > 0 ? Number(i.unit_cost) : Number(i.last_direct_cost || 0);
            cost += qty * effCost;
            for (const b of (i.bom_components || [])) {
                if ((b.type || 'Item') !== 'Resource' && !String(b.no || '').toUpperCase().startsWith('SRV')) {
                    bomTotal += qty * Number(b.quantity_per || 0) * Number(b.unit_price || 0);
                }
            }
        }
        document.getElementById('grand-total').textContent = money(total);
        document.getElementById('bom-grand-total').textContent = money(bomTotal);
        document.getElementById('total-cost').textContent = money(cost);
        const margin = (total > 0 && cost > 0) ? (((total - cost) / total) * 100).toFixed(1) : '0.0';
        document.getElementById('total-margin').textContent = `${margin}%`;
    }

    function collectPayload() {
        return {
            customer_no: document.getElementById('customer_no').value.trim() || null,
            customer_name: document.getElementById('customer_name').value.trim() || null,
            customer_phone: document.getElementById('customer_phone').value.trim() || null,
            is_custom_order: document.getElementById('is_custom_order').checked,
            notes: document.getElementById('notes').value.trim() || null,
            items: state.items,
        };
    }

    async function saveDraft(silent = false) {
        if (state.items.length === 0) {
            showAlert('Please scan or add at least one item first.', 'error');
            return false;
        }

        const isUpdate = !!state.id;
        const url = isUpdate ? `${ROUTES.baseQuotes}/${state.id}` : ROUTES.store;
        const method = isUpdate ? 'PUT' : 'POST';

        try {
            const res = await fetch(url, {
                method,
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF,
                },
                body: JSON.stringify(collectPayload()),
            });
            const data = await res.json();
            if (!res.ok) {
                showAlert(data.message || 'Could not save draft.', 'error');
                return false;
            }

            state.id = data.quote.id;
            state.draft_no = data.quote.draft_no;
            document.getElementById('header-title').textContent = state.draft_no;

            const printBtn = document.getElementById('print-btn');
            printBtn.classList.remove('opacity-40', 'pointer-events-none');

            const printClassicBtn = document.getElementById('print-classic-btn');
            printClassicBtn.classList.remove('opacity-40', 'pointer-events-none');
            document.getElementById('refresh-prices-btn').classList.remove('hidden');
            updatePdfLinks();

            if (!isUpdate && data.show_url) {
                window.history.replaceState({}, '', data.show_url);
            }

            if (!silent) showAlert(data.message, 'success');
            return true;
        } catch (e) {
            showAlert('Network error saving draft.', 'error');
            return false;
        }
    }

    async function refreshDraftPrices() {
        if (!state.id || state.status === 'synced') return;
        const btn = document.getElementById('refresh-prices-btn');
        btn.disabled = true;
        btn.textContent = 'Refreshing...';

        try {
            const res = await fetch(`${ROUTES.baseQuotes}/${state.id}/refresh-prices`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF,
                },
            });
            const data = await res.json();
            if (!res.ok) {
                showAlert(data.message || 'Could not refresh prices from BC.', 'error');
                return;
            }
            state.items = data.items || state.items;
            renderItems();
            showAlert(data.message, 'success');
        } catch (e) {
            showAlert('Network error refreshing prices from BC.', 'error');
        } finally {
            btn.disabled = false;
            btn.textContent = 'Refresh BC Prices';
        }
    }

    async function syncToBc() {
        if (state.status === 'synced') {
            showAlert(`Already synced to BC as ${state.bc_quote_no}.`, 'info');
            return;
        }

        const custNo = document.getElementById('customer_no').value.trim();
        if (!custNo) {
            showAlert('Please link a BC Customer (search or click "+ Create New Customer in BC") before syncing.', 'error');
            return;
        }

        const saved = await saveDraft(true);
        if (!saved) return;

        const btn = document.getElementById('sync-bc-btn');
        btn.disabled = true;
        btn.textContent = 'Syncing to BC...';

        try {
            const res = await fetch(`${ROUTES.baseQuotes}/${state.id}/sync-bc`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF,
                },
            });
            const data = await res.json();
            if (!res.ok) {
                showAlert(data.message || 'BC Sync failed.', 'error');
                btn.disabled = false;
                btn.textContent = 'Sync to BC Sales Quote';
                return;
            }

            state.status = 'synced';
            state.bc_quote_no = data.quote.bc_quote_no;

            const badge = document.getElementById('status-badge');
            badge.className = 'px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800';
            badge.textContent = `Synced to BC: ${state.bc_quote_no}`;
            btn.textContent = `Synced: ${state.bc_quote_no}`;
            document.getElementById('save-draft-btn').classList.add('hidden');
            document.getElementById('refresh-prices-btn').classList.add('hidden');

            showAlert(data.message, 'success');
            renderItems();
        } catch (e) {
            showAlert('Network error syncing to Business Central.', 'error');
            btn.disabled = false;
            btn.textContent = 'Sync to BC Sales Quote';
        }
    }

    if (state.status === 'synced') {
        document.getElementById('sync-bc-btn').disabled = true;
        document.getElementById('save-draft-btn').classList.add('hidden');
    }

    updateCustomerBadge();
    renderItems();

    // Auto-load items passed from Showroom Catalog (/quotes/create?items=TS251037NL,...)
    (async function preloadFromCatalog() {
        if (state.id || state.items.length > 0) return;
        const params = new URLSearchParams(window.location.search);
        const raw = params.get('items') || params.get('item');
        if (!raw) return;
        const codes = raw.split(',').map(s => s.trim()).filter(Boolean);
        if (codes.length === 0) return;

        showAlert(`Loading ${codes.length} selected piece(s) from Business Central...`, 'info');
        for (const code of codes) {
            try {
                const res = await fetch(`${ROUTES.findItem}?code=${encodeURIComponent(code)}`);
                const data = await res.json();
                if (res.ok && data.item) {
                    addItemToQuote(data.item);
                }
            } catch (e) {}
        }
        showAlert(`Loaded ${state.items.length} piece(s) from Showroom Catalog.`, 'success');
    })();
</script>
@endpush

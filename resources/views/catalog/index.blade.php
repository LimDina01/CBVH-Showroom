@extends('layouts.app')

@section('title', 'Showroom Catalog — CBVH QuickQuote')

@section('content')
<div class="space-y-5 pb-24">
    <!-- Top Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-semibold text-stone-900 tracking-wide">
                    {{ $kiosk ? 'CBVH Fine Jewelry Collection' : 'Showroom Catalog' }}
                </h1>
                @if($kiosk)
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gold-100 text-gold-700">Customer View</span>
                @endif
            </div>
            <p class="text-sm text-stone-500 mt-0.5">
                Tap any piece to view live gemstone &amp; gold specifications{{ $kiosk ? '.' : ', or select pieces to start a QuickQuote.' }}
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if(!$kiosk)
                <button type="button" id="sync-catalog-btn" onclick="openSyncModal()"
                        class="px-3.5 py-2 rounded-lg border border-stone-300 bg-white hover:bg-stone-50 text-stone-700 text-xs font-semibold transition">
                    Sync Catalog from BC
                </button>
                <a href="{{ route('catalog.index', array_merge(request()->query(), ['kiosk' => 1])) }}"
                   class="px-3.5 py-2 rounded-lg bg-gold-600 hover:bg-gold-700 text-white text-xs font-semibold shadow-sm transition">
                    Customer Mode
                </a>
            @else
                <a href="{{ route('catalog.index', collect(request()->query())->except('kiosk')->all()) }}"
                   class="px-3.5 py-2 rounded-lg border border-stone-300 bg-white hover:bg-stone-50 text-stone-700 text-xs font-semibold transition">
                    Exit Customer Mode
                </a>
            @endif
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="bg-white rounded-2xl border border-stone-200/90 shadow-xs p-4 space-y-3.5">
        <!-- Row 1: Category Pills (single clean horizontal row) -->
        <div class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-1.5 overflow-x-auto pb-0.5">
                @php
                    $categories = ['all' => 'All', 'Necklace' => 'Necklaces', 'Chain' => 'Chains', 'Ring' => 'Rings', 'Earring' => 'Earrings', 'Pendant' => 'Pendants', 'Bracelet' => 'Bracelets', 'Charm' => 'Charms', 'Other' => 'Other'];
                @endphp
                @foreach($categories as $key => $label)
                    @php
                        $count = $key === 'all' ? $totalPriced : ($typeCounts[$key] ?? 0);
                    @endphp
                    @if($key === 'all' || $count > 0)
                        <a href="{{ route('catalog.index', array_filter(['type' => $key, 'q' => $search, 'in_stock' => $inStock ? 1 : null, 'price_range' => $priceRange !== 'all' ? $priceRange : null, 'sort' => $sort !== 'default' ? $sort : null, 'kiosk' => $kiosk ? 1 : null])) }}"
                           class="shrink-0 px-3.5 py-1.5 rounded-full text-xs font-medium transition {{ $type === $key ? 'bg-stone-900 text-white shadow-xs' : 'bg-stone-100 text-stone-700 hover:bg-stone-200/80' }}">
                            {{ $label }}
                            <span class="ml-1 {{ $type === $key ? 'text-gold-200' : 'text-stone-400' }}">{{ $count }}</span>
                        </a>
                    @endif
                @endforeach
            </div>

            @if(!$kiosk && $lastSynced)
                <div class="hidden xl:block shrink-0 text-[11px] text-stone-400">
                    {{ $items->total() }} pieces · Synced {{ \Carbon\Carbon::parse($lastSynced)->timezone('Asia/Phnom_Penh')->format('d M, g:i A') }}
                </div>
            @endif
        </div>

        <!-- Row 2: Search, Price Filter, Sort & In-Stock Toggle -->
        <form method="GET" action="{{ route('catalog.index') }}" class="pt-3 border-t border-stone-100 flex flex-col md:flex-row md:items-center gap-2.5">
            <input type="hidden" name="type" value="{{ $type }}">
            @if($kiosk)<input type="hidden" name="kiosk" value="1">@endif

            <div class="flex-1 flex items-center gap-2">
                <input type="text" name="q" value="{{ $search }}" placeholder="Search item code or jewelry name (e.g. TS251037NL)..."
                       class="flex-1 min-w-0 rounded-xl border border-stone-200 bg-stone-50/70 focus:bg-white px-3.5 py-2 text-sm focus:border-gold-600 focus:ring-2 focus:ring-gold-100 outline-none transition">
                <button type="submit" class="px-4 py-2 rounded-xl bg-stone-900 hover:bg-stone-800 text-white text-sm font-medium shrink-0 transition">
                    Search
                </button>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <select name="price_range" onchange="this.form.submit()"
                        class="rounded-xl border border-stone-200 bg-white px-3 py-2 text-xs font-medium text-stone-700 outline-none focus:border-gold-600 cursor-pointer">
                    <option value="all" {{ $priceRange === 'all' ? 'selected' : '' }}>All Prices</option>
                    <option value="under_1000" {{ $priceRange === 'under_1000' ? 'selected' : '' }}>Under $1,000</option>
                    <option value="1000_3000" {{ $priceRange === '1000_3000' ? 'selected' : '' }}>$1,000 – $3,000</option>
                    <option value="3000_8000" {{ $priceRange === '3000_8000' ? 'selected' : '' }}>$3,000 – $8,000</option>
                    <option value="over_8000" {{ $priceRange === 'over_8000' ? 'selected' : '' }}>$8,000+</option>
                </select>

                <select name="sort" onchange="this.form.submit()"
                        class="rounded-xl border border-stone-200 bg-white px-3 py-2 text-xs font-medium text-stone-700 outline-none focus:border-gold-600 cursor-pointer">
                    <option value="default" {{ $sort === 'default' ? 'selected' : '' }}>Sort: Featured</option>
                    <option value="price_asc" {{ $sort === 'price_asc' ? 'selected' : '' }}>Price: Low &rarr; High</option>
                    <option value="price_desc" {{ $sort === 'price_desc' ? 'selected' : '' }}>Price: High &rarr; Low</option>
                </select>

                <label class="inline-flex items-center gap-1.5 text-xs font-medium text-stone-700 px-3 py-2 rounded-xl bg-white border border-stone-200 hover:border-stone-300 cursor-pointer select-none transition">
                    <input type="checkbox" name="in_stock" value="1" {{ $inStock ? 'checked' : '' }} onchange="this.form.submit()" class="rounded border-stone-300 text-gold-600">
                    In Stock Only
                </label>

                @if($search !== '' || $priceRange !== 'all' || $sort !== 'default' || $inStock)
                    <a href="{{ route('catalog.index', array_filter(['type' => $type, 'kiosk' => $kiosk ? 1 : null])) }}"
                       class="px-2.5 py-2 text-xs font-medium text-stone-500 hover:text-stone-900">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Product Grid -->
    @if($items->isEmpty())
        <div class="bg-white rounded-2xl border border-stone-200 p-12 text-center space-y-3">
            <div class="text-stone-500 text-sm">No showroom pieces match your filter.</div>
            @if(!$kiosk)
                <button type="button" onclick="openSyncModal()" class="px-4 py-2 rounded-xl bg-stone-900 text-white text-sm font-medium">
                    Sync Catalog from Business Central
                </button>
            @endif
        </div>
    @else
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5">
            @foreach($items as $item)
            <div class="group bg-white rounded-2xl border border-stone-200/90 shadow-xs hover:shadow-lg hover:border-gold-500/70 transition-all duration-200 overflow-hidden flex flex-col">
                <!-- Clickable Photo Area (top-left kept completely clear so CBVH watermark stays visible) -->
                <button type="button" onclick='openProductModal(@json($item->item_no), @json($item->description), {{ (float) $item->unit_price }}, {{ (float) $item->inventory }}, @json($item->jewelry_type))'
                        class="relative aspect-square bg-stone-100 overflow-hidden w-full text-left">
                    <img src="{{ $item->photoUrl() }}" loading="lazy" alt="{{ $item->description }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute top-2.5 right-2.5">
                        @if((float) $item->inventory > 0)
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-white/90 backdrop-blur-xs text-emerald-700 border border-emerald-200/80 shadow-xs">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                In Stock
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-stone-900/75 backdrop-blur-xs text-stone-100 shadow-xs">
                                Made to Order
                            </span>
                        @endif
                    </div>
                </button>

                <!-- Card Info -->
                <div class="p-4 flex-1 flex flex-col justify-between gap-3">
                    <button type="button" onclick='openProductModal(@json($item->item_no), @json($item->description), {{ (float) $item->unit_price }}, {{ (float) $item->inventory }}, @json($item->jewelry_type))'
                            class="text-left space-y-1">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-[11px] font-bold text-gold-700 tracking-tight">{{ $item->item_no }}</span>
                            <span class="text-[10px] font-medium uppercase tracking-wider text-stone-400">{{ $item->jewelry_type }}</span>
                        </div>
                        <div class="text-[13px] font-medium text-stone-800 line-clamp-2 leading-snug group-hover:text-stone-950">{{ $item->description }}</div>
                    </button>

                    <div class="flex items-center justify-between gap-2 pt-3 border-t border-stone-100">
                        <div class="text-base font-bold text-stone-900 font-mono tracking-tight">
                            ${{ number_format((float) $item->unit_price, 2) }}
                        </div>
                        @if(!$kiosk)
                            <button type="button" id="tray-btn-{{ $item->item_no }}"
                                    onclick='toggleTrayItem(@json($item->item_no), @json($item->description), {{ (float) $item->unit_price }})'
                                    class="px-3 py-1.5 rounded-lg border border-stone-300 hover:border-gold-600 hover:bg-gold-50 text-xs font-semibold text-stone-700 transition">
                                + Select
                            </button>
                        @else
                            <button type="button" onclick='openProductModal(@json($item->item_no), @json($item->description), {{ (float) $item->unit_price }}, {{ (float) $item->inventory }}, @json($item->jewelry_type))'
                                    class="text-xs font-semibold text-gold-700 hover:underline">
                                View Details &rarr;
                            </button>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        @if($items->hasPages())
            <div class="pt-4">
                {{ $items->links() }}
            </div>
        @endif
    @endif
</div>

<!-- Product Detail & Live BOM Modal -->
<div id="product-modal" class="hidden fixed inset-0 z-50 bg-stone-950/60 backdrop-blur-xs flex items-center justify-center p-4" onclick="if(event.target===this) closeProductModal()">
    <div class="bg-white rounded-2xl shadow-2xl max-w-3xl w-full max-h-[90vh] overflow-hidden flex flex-col">
        <div class="px-6 py-4 border-b border-stone-200 flex items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <span id="modal-item-no" class="font-mono text-xs font-bold px-2 py-0.5 rounded bg-gold-50 text-gold-700 border border-gold-200"></span>
                    <span id="modal-type" class="text-xs text-stone-500"></span>
                    <span id="modal-stock-badge" class="px-2 py-0.5 rounded-full text-[10px] font-semibold"></span>
                </div>
                <h2 id="modal-desc" class="text-lg font-semibold text-stone-900 mt-1"></h2>
            </div>
            <button type="button" onclick="closeProductModal()" class="w-8 h-8 rounded-full hover:bg-stone-100 text-stone-500 text-xl leading-none flex items-center justify-center">&times;</button>
        </div>

        <div class="p-6 overflow-y-auto overscroll-contain grid grid-cols-1 md:grid-cols-12 gap-6">
            <!-- Left: Photo & Price -->
            <div class="md:col-span-5 space-y-4">
                <button type="button" onclick="openLightbox()" class="group relative aspect-square w-full rounded-xl overflow-hidden bg-stone-100 border border-stone-200 block cursor-zoom-in">
                    <img id="modal-photo" src="" alt="Jewelry" class="w-full h-full object-contain group-hover:scale-105 transition duration-200">
                    <span class="absolute bottom-2 right-2 px-2 py-0.5 rounded-md bg-stone-900/75 text-white text-[10px] font-medium">
                        Tap to zoom
                    </span>
                </button>
                <div class="rounded-xl bg-stone-50 border border-stone-200 p-4 flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-stone-500">Selling Price</span>
                    <span id="modal-price" class="text-xl font-bold font-mono text-stone-900"></span>
                </div>
            </div>

            <!-- Right: Live BOM / Materials Breakdown -->
            <div class="md:col-span-7 flex flex-col">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-stone-500">Materials &amp; Gemstone Specifications</h3>
                    <span id="modal-bom-count" class="text-xs text-stone-400"></span>
                </div>

                <div id="modal-bom-body" class="flex-1 rounded-xl border border-stone-200 bg-stone-50/50 p-3.5 max-h-80 overflow-y-auto space-y-1.5 text-sm">
                    <div class="text-xs text-stone-400 py-8 text-center">Loading live specifications from Business Central...</div>
                </div>
            </div>
        </div>

        <div class="px-6 py-4 bg-stone-50 border-t border-stone-200 flex flex-wrap items-center justify-between gap-3">
            <button type="button" onclick="closeProductModal()" class="px-4 py-2 rounded-lg border border-stone-300 bg-white hover:bg-stone-100 text-sm font-medium text-stone-700">
                Close
            </button>
            @if(!$kiosk)
            <div class="flex items-center gap-2">
                <button type="button" id="modal-tray-btn" onclick="toggleModalItemInTray()"
                        class="px-4 py-2 rounded-lg border border-gold-600 text-gold-700 hover:bg-gold-50 text-sm font-medium transition">
                    + Add to Selection
                </button>
                <a id="modal-quote-link" href="#"
                   class="px-4 py-2 rounded-lg bg-stone-900 hover:bg-stone-800 text-white text-sm font-medium shadow-sm transition">
                    Start QuickQuote &rarr;
                </a>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Floating Selection Tray (Staff Mode) -->
@if(!$kiosk)
<div id="selection-tray" class="hidden fixed bottom-5 left-1/2 -translate-x-1/2 z-40 bg-stone-900 text-white rounded-2xl shadow-2xl border border-gold-600/50 px-5 py-3 flex items-center gap-5 max-w-xl w-[92%]">
    <div class="flex-1 min-w-0">
        <div class="text-xs text-gold-200 font-semibold" id="tray-count">0 pieces selected</div>
        <div class="text-sm font-bold font-mono" id="tray-total">$0.00</div>
    </div>
    <button type="button" onclick="clearTray()" class="text-xs text-stone-400 hover:text-white">Clear</button>
    <a id="tray-quote-link" href="#" class="px-4 py-2 rounded-xl bg-gold-600 hover:bg-gold-500 text-white text-sm font-semibold whitespace-nowrap shadow transition">
        Create QuickQuote &rarr;
    </a>
</div>
@endif

<!-- Sync Catalog Progress Modal -->
@if(!$kiosk)
<div id="sync-modal" class="hidden fixed inset-0 z-50 bg-stone-950/60 backdrop-blur-xs flex items-center justify-center p-4" onclick="if(event.target===this && !syncRunning) closeSyncModal()">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full overflow-hidden">
        <div class="px-6 py-4 bg-stone-900 text-white flex items-center justify-between">
            <div>
                <h2 class="text-base font-semibold">Sync Catalog from Business Central</h2>
                <p class="text-[11px] text-stone-400">Pulls newest priced FIN items in batches of 100</p>
            </div>
            <button type="button" id="sync-close-x" onclick="closeSyncModal()" class="text-stone-400 hover:text-white text-xl leading-none">&times;</button>
        </div>

        <div class="p-6 space-y-4">
            <!-- Options (disabled while running) -->
            <div id="sync-options" class="space-y-3">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-semibold uppercase text-stone-500 mb-1">Max Items</label>
                        <select id="sync-limit" class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                            <option value="200">200 newest</option>
                            <option value="300" selected>300 newest</option>
                            <option value="500">500 newest</option>
                            <option value="1000">1,000 newest</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold uppercase text-stone-500 mb-1">Modified Since</label>
                        <input id="sync-since" type="date" value="2026-06-01" class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm">
                    </div>
                </div>
                <label class="flex items-center gap-2 text-xs text-stone-700 cursor-pointer">
                    <input id="sync-in-stock" type="checkbox" checked class="rounded border-stone-300 text-gold-600">
                    In-Stock items only (inventory &gt; 0)
                </label>
            </div>

            <!-- Live Progress Area -->
            <div id="sync-progress-wrap" class="hidden space-y-2.5 pt-2">
                <div class="flex items-center justify-between text-xs font-semibold">
                    <span id="sync-status-label" class="text-stone-800">Connecting to BC...</span>
                    <span id="sync-pct-label" class="font-mono text-gold-700">0%</span>
                </div>
                <div class="w-full h-2.5 bg-stone-100 rounded-full overflow-hidden border border-stone-200">
                    <div id="sync-progress-bar" class="h-full bg-gold-600 transition-all duration-300 rounded-full" style="width: 0%"></div>
                </div>
                <div id="sync-log" class="max-h-36 overflow-y-auto rounded-lg bg-stone-50 border border-stone-200 p-2.5 text-[11px] font-mono text-stone-600 space-y-1"></div>
            </div>
        </div>

        <div class="px-6 py-4 bg-stone-50 border-t border-stone-200 flex items-center justify-end gap-2">
            <button type="button" id="sync-cancel-btn" onclick="cancelOrCloseSync()"
                    class="px-4 py-2 rounded-lg border border-stone-300 bg-white hover:bg-stone-100 text-sm font-medium text-stone-700">
                Close
            </button>
            <button type="button" id="sync-start-btn" onclick="startChunkedSync()"
                    class="px-4 py-2 rounded-lg bg-stone-900 hover:bg-stone-800 text-white text-sm font-medium shadow-sm transition">
                Start Sync
            </button>
            <button type="button" id="sync-done-btn" onclick="window.location.reload()"
                    class="hidden px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium shadow-sm transition">
                Done &amp; Refresh
            </button>
        </div>
    </div>
</div>
@endif

<!-- Toast -->
<div id="catalog-toast" class="hidden fixed bottom-5 right-5 z-50 max-w-md rounded-xl px-4 py-3 text-sm font-medium border shadow-lg"></div>

<!-- Fullscreen Image Zoom Lightbox -->
<div id="photo-lightbox" class="hidden fixed inset-0 z-[60] bg-stone-950/90 backdrop-blur-xs flex items-center justify-center p-4" onclick="closeLightbox()">
    <button type="button" onclick="closeLightbox()" class="fixed top-4 right-4 w-10 h-10 rounded-full bg-white/15 hover:bg-white/25 text-white text-2xl leading-none flex items-center justify-center">&times;</button>
    <div class="max-w-3xl max-h-[88vh] flex flex-col items-center gap-3" onclick="event.stopPropagation()">
        <img id="lightbox-img" src="" alt="Zoomed Jewelry" onclick="toggleLightboxScale()"
             class="max-h-[80vh] w-auto rounded-xl shadow-2xl bg-white object-contain cursor-zoom-in transition-transform duration-200">
        <div id="lightbox-caption" class="text-xs text-stone-300 font-mono text-center"></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const CSRF = document.querySelector('meta[name="csrf-token"]').content;
    const ROUTES = {
        findItem: @json(route('api.bc.items.find')),
        syncCatalog: @json(route('catalog.sync')),
        photoBase: @json(url('/catalog/photo')),
        createQuote: @json(route('quotes.create')),
    };

    let selectedTray = [];
    let activeModalItem = null;

    function money(val) {
        return '$' + Number(val || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;').replace(/'/g, '&#039;');
    }

    function showToast(msg, type = 'success') {
        const box = document.getElementById('catalog-toast');
        box.className = 'fixed bottom-5 right-5 z-50 max-w-md rounded-xl px-4 py-3 text-sm font-medium border shadow-lg ' +
            (type === 'error' ? 'bg-rose-50 border-rose-200 text-rose-800' : 'bg-emerald-50 border-emerald-200 text-emerald-800');
        box.textContent = msg;
        box.classList.remove('hidden');
        setTimeout(() => box.classList.add('hidden'), 4000);
    }

    let syncRunning = false;
    let syncCancelled = false;

    function openSyncModal() {
        document.getElementById('sync-progress-wrap').classList.add('hidden');
        document.getElementById('sync-log').innerHTML = '';
        document.getElementById('sync-progress-bar').style.width = '0%';
        document.getElementById('sync-pct-label').textContent = '0%';
        document.getElementById('sync-start-btn').classList.remove('hidden');
        document.getElementById('sync-done-btn').classList.add('hidden');
        document.getElementById('sync-cancel-btn').textContent = 'Close';
        setSyncInputsDisabled(false);
        document.body.style.overflow = 'hidden';
        document.getElementById('sync-modal').classList.remove('hidden');
    }

    function closeSyncModal() {
        if (syncRunning) return;
        document.getElementById('sync-modal').classList.add('hidden');
        document.body.style.overflow = '';
    }

    function cancelOrCloseSync() {
        if (syncRunning) {
            syncCancelled = true;
            appendSyncLog('Stopping after current batch...', 'text-amber-700');
            return;
        }
        closeSyncModal();
    }

    function setSyncInputsDisabled(disabled) {
        ['sync-limit', 'sync-since', 'sync-in-stock', 'sync-start-btn'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.disabled = disabled;
        });
    }

    function appendSyncLog(text, colorClass = 'text-stone-600') {
        const log = document.getElementById('sync-log');
        const line = document.createElement('div');
        line.className = colorClass;
        line.textContent = text;
        log.appendChild(line);
        log.scrollTop = log.scrollHeight;
    }

    async function startChunkedSync() {
        const targetLimit = Number(document.getElementById('sync-limit').value || 300);
        const since = document.getElementById('sync-since').value || null;
        const inStock = document.getElementById('sync-in-stock').checked;
        const chunkSize = 100;

        syncRunning = true;
        syncCancelled = false;
        setSyncInputsDisabled(true);
        document.getElementById('sync-start-btn').classList.add('hidden');
        document.getElementById('sync-done-btn').classList.add('hidden');
        document.getElementById('sync-cancel-btn').textContent = 'Stop';
        document.getElementById('sync-progress-wrap').classList.remove('hidden');
        document.getElementById('sync-log').innerHTML = '';

        let syncedTotal = 0;
        let skip = 0;
        let batchNo = 0;
        let totalInvalidated = 0;
        const startedAt = Date.now();

        appendSyncLog(`Starting sync (up to ${targetLimit} items${inStock ? ', in-stock' : ''}${since ? ', since ' + since : ''})...`);

        try {
            while (syncedTotal < targetLimit && !syncCancelled) {
                batchNo++;
                const take = Math.min(chunkSize, targetLimit - syncedTotal);
                document.getElementById('sync-status-label').textContent = `Fetching batch ${batchNo} (${syncedTotal} / ${targetLimit})...`;

                const res = await fetch(ROUTES.syncCatalog, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF,
                    },
                    body: JSON.stringify({ skip, chunk_size: take, in_stock: inStock, since }),
                });
                const data = await res.json();

                if (!res.ok) {
                    throw new Error(data.message || `HTTP ${res.status}`);
                }

                syncedTotal += Number(data.count || 0);
                totalInvalidated += Number(data.invalidated_photos || 0);
                const pct = Math.min(100, Math.round((syncedTotal / targetLimit) * 100));
                document.getElementById('sync-progress-bar').style.width = `${pct}%`;
                document.getElementById('sync-pct-label').textContent = `${pct}%`;

                appendSyncLog(`Batch ${batchNo}: +${data.count} items in ${data.duration}s (Total: ${syncedTotal})`);

                if (!data.has_more || data.count === 0) {
                    break;
                }
                skip += take;
            }

            const elapsed = ((Date.now() - startedAt) / 1000).toFixed(1);
            document.getElementById('sync-progress-bar').style.width = '100%';
            document.getElementById('sync-pct-label').textContent = '100%';
            document.getElementById('sync-status-label').textContent = syncCancelled
                ? `Stopped — synced ${syncedTotal} items`
                : `Completed — synced ${syncedTotal} items in ${elapsed}s`;
            appendSyncLog(
                `Done! ${syncedTotal} items synced in ${elapsed}s` + (totalInvalidated > 0 ? ` (${totalInvalidated} updated photos queued)` : ''),
                'text-emerald-700 font-semibold'
            );
            document.getElementById('sync-done-btn').classList.remove('hidden');
        } catch (err) {
            document.getElementById('sync-status-label').textContent = 'Sync failed';
            appendSyncLog(`Error: ${err.message}`, 'text-rose-600 font-semibold');
            document.getElementById('sync-start-btn').classList.remove('hidden');
        } finally {
            syncRunning = false;
            setSyncInputsDisabled(false);
            document.getElementById('sync-cancel-btn').textContent = 'Close';
        }
    }

    async function openProductModal(itemNo, description, unitPrice, inventory, type) {
        activeModalItem = { item_no: itemNo, description, unit_price: unitPrice };

        document.getElementById('modal-item-no').textContent = itemNo;
        document.getElementById('modal-type').textContent = type;
        document.getElementById('modal-desc').textContent = description;
        document.getElementById('modal-price').textContent = money(unitPrice);
        document.getElementById('modal-photo').src = `${ROUTES.photoBase}/${encodeURIComponent(itemNo)}`;

        const stockBadge = document.getElementById('modal-stock-badge');
        if (Number(inventory) > 0) {
            stockBadge.className = 'px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-100 text-emerald-800';
            stockBadge.textContent = `In Stock (${inventory})`;
        } else {
            stockBadge.className = 'px-2 py-0.5 rounded-full text-[10px] font-semibold bg-stone-200 text-stone-700';
            stockBadge.textContent = 'Made to Order';
        }

        const quoteLink = document.getElementById('modal-quote-link');
        if (quoteLink) {
            quoteLink.href = `${ROUTES.createQuote}?items=${encodeURIComponent(itemNo)}`;
        }
        updateModalTrayBtn();

        const bomBody = document.getElementById('modal-bom-body');
        document.getElementById('modal-bom-count').textContent = '';
        bomBody.innerHTML = '<div class="text-xs text-stone-400 py-8 text-center">Loading live specifications from Business Central...</div>';
        document.body.style.overflow = 'hidden';
        document.getElementById('product-modal').classList.remove('hidden');

        try {
            const res = await fetch(`${ROUTES.findItem}?code=${encodeURIComponent(itemNo)}`);
            const data = await res.json();
            if (!res.ok || !data.item) {
                bomBody.innerHTML = '<div class="text-xs text-stone-400 py-6 text-center">No additional BOM details available.</div>';
                return;
            }

            // Refresh live price from BC
            if (Number(data.item.unit_price) > 0) {
                document.getElementById('modal-price').textContent = money(data.item.unit_price);
                activeModalItem.unit_price = Number(data.item.unit_price);
            }

            // Filter out internal SRV workshop labor lines for customer-facing display
            const materials = (data.item.bom_components || []).filter(c =>
                (c.type || 'Item') !== 'Resource' && !String(c.no || '').toUpperCase().startsWith('SRV')
            );

            document.getElementById('modal-bom-count').textContent = materials.length > 0 ? `${materials.length} material(s)` : '';

            if (materials.length === 0) {
                bomBody.innerHTML = `
                    <div class="text-xs text-stone-500 py-6 text-center space-y-1">
                        <div>No Assembly BOM breakdown recorded for this piece.</div>
                        <div class="text-stone-400">${escapeHtml(data.item.material_specs || '')}</div>
                    </div>`;
                return;
            }

            bomBody.innerHTML = materials.map(m => `
                <div class="flex items-center justify-between gap-3 py-1.5 px-2.5 rounded-lg bg-white border border-stone-200/70">
                    <div class="min-w-0">
                        <span class="font-mono text-[11px] font-semibold text-gold-700 mr-1.5">${escapeHtml(m.no)}</span>
                        <span class="text-xs text-stone-800">${escapeHtml(m.description)}</span>
                    </div>
                    <span class="font-mono text-xs font-semibold text-stone-700 shrink-0">
                        ${Number(m.quantity_per || 0)} ${escapeHtml(m.uom || '')}
                    </span>
                </div>
            `).join('');
        } catch (e) {
            bomBody.innerHTML = '<div class="text-xs text-rose-600 py-6 text-center">Could not fetch live BOM from Business Central.</div>';
        }
    }

    function closeProductModal() {
        document.getElementById('product-modal').classList.add('hidden');
        if (document.getElementById('photo-lightbox').classList.contains('hidden')) {
            document.body.style.overflow = '';
        }
    }

    function toggleTrayItem(itemNo, description, unitPrice) {
        const idx = selectedTray.findIndex(i => i.item_no === itemNo);
        if (idx >= 0) {
            selectedTray.splice(idx, 1);
        } else {
            selectedTray.push({ item_no: itemNo, description, unit_price: Number(unitPrice || 0) });
        }
        renderTray();
    }

    function toggleModalItemInTray() {
        if (!activeModalItem) return;
        toggleTrayItem(activeModalItem.item_no, activeModalItem.description, activeModalItem.unit_price);
        updateModalTrayBtn();
    }

    function updateModalTrayBtn() {
        const btn = document.getElementById('modal-tray-btn');
        if (!btn || !activeModalItem) return;
        const exists = selectedTray.some(i => i.item_no === activeModalItem.item_no);
        btn.textContent = exists ? '✓ In Selection' : '+ Add to Selection';
    }

    function clearTray() {
        selectedTray = [];
        renderTray();
    }

    function renderTray() {
        const tray = document.getElementById('selection-tray');
        if (!tray) return;

        document.querySelectorAll('[id^="tray-btn-"]').forEach(btn => {
            const no = btn.id.replace('tray-btn-', '');
            const selected = selectedTray.some(i => i.item_no === no);
            btn.textContent = selected ? '✓ Selected' : '+ Select';
            btn.className = selected
                ? 'px-2.5 py-1 rounded-lg bg-gold-600 text-white text-xs font-semibold transition'
                : 'px-2.5 py-1 rounded-lg border border-stone-300 hover:border-gold-600 hover:bg-gold-50 text-xs font-semibold text-stone-700 transition';
        });

        updateModalTrayBtn();

        if (selectedTray.length === 0) {
            tray.classList.add('hidden');
            return;
        }

        const total = selectedTray.reduce((sum, i) => sum + Number(i.unit_price || 0), 0);
        document.getElementById('tray-count').textContent = `${selectedTray.length} piece(s) selected`;
        document.getElementById('tray-total').textContent = money(total);
        document.getElementById('tray-quote-link').href = `${ROUTES.createQuote}?items=${encodeURIComponent(selectedTray.map(i => i.item_no).join(','))}`;
        tray.classList.remove('hidden');
    }

    let lightboxZoomed = false;

    function openLightbox() {
        const src = document.getElementById('modal-photo').src;
        if (!src) return;
        const img = document.getElementById('lightbox-img');
        img.src = src;
        lightboxZoomed = false;
        img.style.transform = 'scale(1)';
        img.classList.remove('cursor-zoom-out');
        img.classList.add('cursor-zoom-in');
        document.getElementById('lightbox-caption').textContent =
            `${document.getElementById('modal-item-no').textContent} · ${document.getElementById('modal-desc').textContent} (Tap image to toggle 1.6x zoom, or pinch on iPad)`;
        document.getElementById('photo-lightbox').classList.remove('hidden');
    }

    function toggleLightboxScale() {
        const img = document.getElementById('lightbox-img');
        lightboxZoomed = !lightboxZoomed;
        img.style.transform = lightboxZoomed ? 'scale(1.6)' : 'scale(1)';
        img.classList.toggle('cursor-zoom-out', lightboxZoomed);
        img.classList.toggle('cursor-zoom-in', !lightboxZoomed);
    }

    function closeLightbox() {
        document.getElementById('photo-lightbox').classList.add('hidden');
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            if (!document.getElementById('photo-lightbox').classList.contains('hidden')) {
                closeLightbox();
            } else {
                closeProductModal();
            }
        }
    });
</script>
@endpush

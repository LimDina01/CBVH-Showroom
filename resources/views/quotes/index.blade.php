@extends('layouts.app')

@section('title', 'Drafts & Quotes — CBVH QuickQuote')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-semibold text-stone-900">Showroom Quotes</h1>
        <p class="text-sm text-stone-500 mt-0.5">Local drafts stay out of Business Central until a customer confirms.</p>
    </div>
    <a href="{{ route('quotes.create') }}"
       class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-stone-900 hover:bg-stone-800 text-white text-sm font-medium shadow-sm transition">
        <span>+ New QuickQuote / Scan QR</span>
    </a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-xl border border-stone-200 p-4">
        <div class="text-xs font-semibold uppercase tracking-wider text-stone-500">Total Inquiries</div>
        <div class="text-2xl font-bold text-stone-900 mt-1">{{ $stats['total'] }}</div>
    </div>
    <div class="bg-white rounded-xl border border-stone-200 p-4">
        <div class="text-xs font-semibold uppercase tracking-wider text-amber-600">Local Drafts (Not in BC)</div>
        <div class="text-2xl font-bold text-amber-700 mt-1">{{ $stats['draft'] }}</div>
    </div>
    <div class="bg-white rounded-xl border border-stone-200 p-4">
        <div class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Synced to BC</div>
        <div class="text-2xl font-bold text-emerald-700 mt-1">{{ $stats['synced'] }}</div>
    </div>
</div>

<div class="bg-white rounded-xl border border-stone-200 shadow-sm overflow-hidden">
    <div class="p-4 border-b border-stone-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-center gap-1.5">
            @foreach(['all' => 'All', 'draft' => 'Local Drafts', 'synced' => 'Synced to BC'] as $key => $label)
                <a href="{{ route('quotes.index', ['status' => $key, 'q' => $search]) }}"
                   class="px-3 py-1.5 rounded-lg text-xs font-medium transition {{ $status === $key ? 'bg-stone-900 text-white' : 'bg-stone-100 text-stone-700 hover:bg-stone-200' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('quotes.index') }}" class="flex items-center gap-2">
            <input type="hidden" name="status" value="{{ $status }}">
            <input type="text" name="q" value="{{ $search }}" placeholder="Search INQ-, 1SQU-, Customer, Phone..."
                   class="w-64 rounded-lg border border-stone-300 px-3 py-1.5 text-sm focus:border-gold-600 outline-none">
            <button type="submit" class="px-3 py-1.5 rounded-lg bg-stone-100 hover:bg-stone-200 text-stone-700 text-sm font-medium">
                Search
            </button>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-stone-50 text-stone-500 text-xs uppercase tracking-wider border-b border-stone-200">
                <tr>
                    <th class="px-4 py-3">Draft No.</th>
                    <th class="px-4 py-3">BC Quote No.</th>
                    <th class="px-4 py-3">Customer</th>
                    <th class="px-4 py-3">Items</th>
                    <th class="px-4 py-3 text-right">Total Price</th>
                    <th class="px-4 py-3">Sales Rep</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse($quotes as $q)
                <tr class="hover:bg-stone-50/70">
                    <td class="px-4 py-3 font-mono font-semibold text-stone-900">
                        <a href="{{ route('quotes.show', $q) }}" class="hover:text-gold-600">{{ $q->draft_no }}</a>
                        <div class="text-[11px] font-sans font-normal text-stone-400">{{ $q->created_at->format('d M Y, H:i') }}</div>
                    </td>
                    <td class="px-4 py-3 font-mono">
                        @if($q->bc_quote_no)
                            <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-semibold">
                                {{ $q->bc_quote_no }}
                            </span>
                        @else
                            <span class="text-stone-400 text-xs">—</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <div class="font-medium text-stone-800">{{ $q->customer_name ?: 'Walk-in Customer' }}</div>
                        <div class="text-xs text-stone-400">
                            {{ $q->customer_no ?: 'No BC Cust.' }}
                            @if($q->customer_phone) · {{ $q->customer_phone }} @endif
                        </div>
                    </td>
                    <td class="px-4 py-3 text-stone-600">
                        {{ $q->items->count() }} item(s)
                        @if($q->is_custom_order)
                            <span class="ml-1 px-1.5 py-0.5 rounded bg-purple-50 text-purple-700 text-[10px] font-semibold">CUSTOM</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right font-semibold text-stone-900">
                        ${{ number_format($q->subtotal, 2) }}
                    </td>
                    <td class="px-4 py-3 text-xs text-stone-600">
                        <div>{{ $q->user?->name }}</div>
                        <div class="font-mono text-stone-400">{{ $q->user?->bc_user_id }}</div>
                    </td>
                    <td class="px-4 py-3">
                        @if($q->status === 'synced')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                                Synced to BC
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                                Local Draft
                            </span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                        <a href="{{ route('quotes.show', $q) }}" class="text-xs font-medium text-stone-700 hover:text-gold-600">Open</a>
                        <a href="{{ route('quotes.pdf', ['draftQuote' => $q, 'theme' => 'modern']) }}" target="_blank" class="text-xs font-medium text-stone-700 hover:underline">PDF</a>
                        <a href="{{ route('quotes.pdf', ['draftQuote' => $q, 'theme' => 'classic']) }}" target="_blank" class="text-xs font-medium text-gold-700 hover:underline">Classic PDF</a>
                        @if($q->status === 'draft')
                            <form method="POST" action="{{ route('quotes.destroy', $q) }}" class="inline"
                                  onsubmit="return confirm('Delete draft {{ $q->draft_no }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-medium text-rose-600 hover:underline">Delete</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-4 py-12 text-center text-stone-400">
                        No showroom quotes yet. Click <strong>+ New QuickQuote</strong> and scan or enter <span class="font-mono text-stone-600">TS251037NL</span> to try it live!
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($quotes->hasPages())
        <div class="p-4 border-t border-stone-200">
            {{ $quotes->links() }}
        </div>
    @endif
</div>
@endsection

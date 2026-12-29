<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quotation {{ $quote->draft_no }} — CBVH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Khmer:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: ui-sans-serif, system-ui, -apple-system, 'Noto Sans Khmer', 'Khmer OS Siemreap', sans-serif;
        }
        @page {
            size: A4 portrait;
            margin: 0;
        }
        .print-layout-table {
            width: 100%;
            border-collapse: collapse;
        }
        .print-footer-spacer {
            height: 0;
        }
        @media print {
            body {
                background: #fff !important;
                padding: 0 !important;
                margin: 0 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .no-print {
                display: none !important;
            }
            .sheet {
                box-shadow: none !important;
                border: none !important;
                margin: 0 !important;
                padding: 0 10mm !important;
                width: 100% !important;
                max-width: 100% !important;
                min-height: 0 !important;
                display: block !important;
            }
            .print-layout-table > thead {
                display: table-header-group;
            }
            .print-layout-table > thead > tr > td {
                padding-top: 10mm !important;
                padding-bottom: 4mm !important;
            }
            .print-layout-table > tfoot {
                display: table-footer-group;
            }
            .print-footer-spacer {
                height: 24mm !important;
            }
            .print-footer {
                position: fixed !important;
                bottom: 8mm !important;
                left: 10mm !important;
                right: 10mm !important;
                margin: 0 !important;
                background: #fff !important;
            }
            tr.item-row {
                break-inside: avoid;
                page-break-inside: avoid;
            }
            .totals-block {
                break-inside: avoid;
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body class="bg-stone-100 text-stone-900 py-8 antialiased">
    <!-- Action Bar (Hidden on Print) -->
    <div class="no-print max-w-[210mm] mx-auto mb-4 flex items-center justify-between px-2">
        <a href="{{ route('quotes.show', $quote) }}" class="text-sm text-stone-600 hover:text-stone-900">&larr; Back to Quote</a>
        <div class="flex items-center gap-2">
            <span class="text-xs text-stone-500">Customer copy (internal cost hidden)</span>
            <a href="{{ route('quotes.pdf', $quote) }}" target="_blank" class="px-4 py-2 rounded-lg bg-amber-700 hover:bg-amber-800 text-white text-sm font-medium shadow">
                Open Clean A4 PDF
            </a>
            <button onclick="window.print()" class="px-4 py-2 rounded-lg bg-stone-900 hover:bg-stone-800 text-white text-sm font-medium shadow">
                Browser Print
            </button>
        </div>
    </div>

    <!-- A4 Sheet -->
    <div class="sheet max-w-[210mm] min-h-[285mm] mx-auto bg-white shadow-lg border border-stone-200 p-8 flex flex-col justify-between">
        <table class="print-layout-table">
            <!-- Repeating Page Header (Repeats on Page 2+ automatically) -->
            <thead>
                <tr>
                    <td class="pb-4">
                        <div class="flex items-start justify-between border-b-2 border-stone-900 pb-3">
                            <div>
                                <div class="text-2xl font-bold tracking-[0.18em] text-stone-900">CBVH JEWELRY</div>
                                <div class="text-xs text-stone-500 mt-1">Showroom Quotation &amp; Product Specification</div>
                            </div>
                            <div class="flex items-start gap-4">
                                <div class="text-right">
                                    <div class="text-xs font-semibold uppercase tracking-widest text-amber-700">Quotation</div>
                                    <div class="font-mono text-base font-bold text-stone-900 mt-0.5">{{ $quote->draft_no }}</div>
                                    @if($quote->bc_quote_no)
                                        <div class="text-[11px] font-mono text-stone-500">BC Ref: {{ $quote->bc_quote_no }}</div>
                                    @endif
                                    <div class="text-xs text-stone-500 mt-1">Date: {{ $quote->created_at->timezone('Asia/Phnom_Penh')->format('d M Y') }}</div>
                                </div>
                                <div id="draft-qr" class="p-1 bg-white border border-stone-200 rounded"></div>
                            </div>
                        </div>
                    </td>
                </tr>
            </thead>

            <!-- Main Flowing Content -->
            <tbody>
                <tr>
                    <td>
                        <!-- Customer & Salesperson Info (Page 1 only) -->
                        <div class="grid grid-cols-2 gap-6 pb-3 text-sm border-b border-stone-200">
                            <div>
                                <div class="text-[10px] font-bold uppercase tracking-wider text-stone-400 mb-1">Prepared For</div>
                                <div class="font-semibold text-stone-900 text-base">{{ $quote->customer_name ?: 'Valued Customer' }}</div>
                                @if($quote->customer_phone)
                                    <div class="text-stone-600 text-xs mt-0.5">Tel: {{ $quote->customer_phone }}</div>
                                @endif
                                @if($quote->customer_no)
                                    <div class="text-stone-400 font-mono text-xs mt-0.5">Customer ID: {{ $quote->customer_no }}</div>
                                @endif
                            </div>
                            <div class="text-right">
                                <div class="text-[10px] font-bold uppercase tracking-wider text-stone-400 mb-1">Sales Consultant</div>
                                <div class="font-semibold text-stone-900">{{ $quote->user?->name }}</div>
                                @if($quote->user?->bc_salesperson_code)
                                    <div class="text-stone-500 font-mono text-xs mt-0.5">Rep Code: {{ $quote->user->bc_salesperson_code }}</div>
                                @endif
                                @if($quote->is_custom_order)
                                    <div class="inline-block mt-1.5 px-2 py-0.5 rounded bg-stone-100 text-stone-700 text-[11px] font-semibold">
                                        Custom Order Inquiry
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Itemized Table (Strictly Price & Material Only — NO COST) -->
                        <div class="mt-4">
                            <table class="w-full text-sm border-collapse">
                                <thead>
                                    <tr class="border-b-2 border-stone-900 text-left text-[11px] uppercase tracking-wider text-stone-600">
                                        <th class="py-2 pr-2 w-8">#</th>
                                        <th class="py-2 pr-2 w-24">Item Code</th>
                                        <th class="py-2 pr-2">Description &amp; Material / Specifications</th>
                                        <th class="py-2 px-1.5 text-right w-12">Qty</th>
                                        <th class="py-2 px-2 text-right w-24">Unit Price</th>
                                        <th class="py-2 pl-2 text-right w-24">Amount</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-stone-200">
                                    @foreach($quote->items as $idx => $item)
                                    <tr class="item-row">
                                        <td class="py-2.5 pr-2 align-top text-stone-500">{{ $idx + 1 }}</td>
                                        <td class="py-2.5 pr-3 align-top font-mono text-xs font-semibold text-stone-800">{{ $item->item_no }}</td>
                                        <td class="py-2.5 pr-3 align-top">
                                            <div class="font-medium text-stone-900">{{ $item->description }}</div>
                                            @if($item->material_specs)
                                                <div class="text-[11px] text-stone-600 mt-0.5">{{ $item->material_specs }}</div>
                                            @endif
                                            @php
                                                $materialBom = collect($item->bom_components ?? [])->filter(fn ($c) => ($c['type'] ?? 'Item') !== 'Resource' && !str_starts_with(strtoupper((string) ($c['no'] ?? '')), 'SRV'))->values();
                                            @endphp
                                            @if($materialBom->isNotEmpty())
                                                <div class="mt-1.5 pl-2.5 border-l-2 border-stone-300 space-y-0.5 max-w-lg">
                                                    @foreach($materialBom as $comp)
                                                        <div class="text-[10px] text-stone-600 flex justify-between items-center gap-4">
                                                            <span class="leading-tight"><span class="font-mono text-stone-700">{{ $comp['no'] ?? '' }}</span> · {{ $comp['description'] ?? '' }}</span>
                                                            <span class="font-mono shrink-0">{{ rtrim(rtrim(number_format((float) ($comp['quantity_per'] ?? 0), 3), '0'), '.') }} {{ $comp['uom'] ?? '' }}</span>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </td>
                                        <td class="py-2.5 px-2 align-top text-right font-mono">{{ rtrim(rtrim(number_format((float) $item->quantity, 2), '0'), '.') }}</td>
                                        <td class="py-2.5 px-2 align-top text-right font-mono">${{ number_format((float) $item->unit_price, 2) }}</td>
                                        <td class="py-2.5 pl-2 align-top text-right font-mono font-semibold text-stone-900">${{ number_format($item->line_total, 2) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Totals -->
                        <div class="totals-block mt-4 flex justify-end">
                            <div class="w-64 space-y-2 border-t-2 border-stone-900 pt-2.5">
                                <div class="flex justify-between text-base font-bold text-stone-900">
                                    <span>Estimated Total (USD)</span>
                                    <span class="font-mono">${{ number_format($quote->subtotal, 2) }}</span>
                                </div>
                            </div>
                        </div>

                        @if($quote->notes)
                        <div class="totals-block mt-6 p-4 rounded-lg bg-stone-50 border border-stone-200 text-xs text-stone-700">
                            <div class="font-semibold uppercase tracking-wider text-stone-500 mb-1">Notes</div>
                            <div class="whitespace-pre-line">{{ $quote->notes }}</div>
                        </div>
                        @endif
                    </td>
                </tr>
            </tbody>

            <!-- Repeating Bottom Spacer (Reserves exact room for the fixed footer on EVERY page) -->
            <tfoot>
                <tr>
                    <td><div class="print-footer-spacer"></div></td>
                </tr>
            </tfoot>
        </table>

        <!-- Fixed Page Footer (Stays anchored to the bottom of EVERY printed page) -->
        <div class="print-footer mt-6 pt-3 border-t border-stone-200 text-[10px] text-stone-500 flex items-end justify-between gap-4">
            <div class="space-y-0.5">
                <p><strong>Terms:</strong> Prices are indicative as of {{ $quote->created_at->timezone('Asia/Phnom_Penh')->format('d M Y') }} and subject to gold/stone market fluctuation and final customization specifications.</p>
                <p>Please present this quotation reference (<strong>{{ $quote->draft_no }}</strong>) when confirming your purchase or custom order at the showroom.</p>
            </div>
            <div class="text-right shrink-0 font-mono text-[9px] text-stone-400">
                Printed {{ now()->timezone('Asia/Phnom_Penh')->format('d-M-y, g:i A') }}
            </div>
        </div>
    </div>

    <script>
        new QRCode(document.getElementById('draft-qr'), {
            text: @json($quote->draft_no),
            width: 58,
            height: 58,
            correctLevel: QRCode.CorrectLevel.M
        });
    </script>
</body>
</html>

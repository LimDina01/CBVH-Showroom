<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
        @page {
            size: A4 portrait;
            margin-top: 34mm;
            margin-bottom: 24mm;
            margin-left: 12mm;
            margin-right: 12mm;
            margin-header: 8mm;
            margin-footer: 8mm;
            header: html_cbvhHeader;
            footer: html_cbvhFooter;
        }
        body {
            font-family: dejavusans, khmeros, sans-serif;
            color: #1c1917;
            font-size: 9.5pt;
            line-height: 1.4;
        }
        .header-table, .footer-table, .info-table, .items-table {
            width: 100%;
            border-collapse: collapse;
        }
        .header-wrap {
            border-bottom: 1.5pt solid #1c1917;
            padding-bottom: 3mm;
        }
        .brand-title {
            font-size: 17pt;
            font-weight: bold;
            letter-spacing: 2.5pt;
            color: #1c1917;
        }
        .brand-sub {
            font-size: 8pt;
            color: #78716c;
            padding-top: 1mm;
        }
        .quote-label {
            font-size: 7.5pt;
            font-weight: bold;
            letter-spacing: 1.5pt;
            color: #b45309;
            text-transform: uppercase;
        }
        .quote-no {
            font-family: dejavusansmono, monospace;
            font-size: 11.5pt;
            font-weight: bold;
            color: #1c1917;
        }
        .quote-meta {
            font-size: 8pt;
            color: #57534e;
        }
        .info-table {
            border-bottom: 0.6pt solid #d6d3d1;
            margin-bottom: 4mm;
        }
        .info-table td {
            padding-bottom: 3.5mm;
            vertical-align: top;
        }
        .label-xs {
            font-size: 7pt;
            font-weight: bold;
            letter-spacing: 0.8pt;
            color: #a8a29e;
            text-transform: uppercase;
        }
        .items-table thead th {
            border-bottom: 1.5pt solid #1c1917;
            padding: 2mm 1.5mm;
            font-size: 7.5pt;
            font-weight: bold;
            letter-spacing: 0.6pt;
            color: #57534e;
            text-transform: uppercase;
            text-align: left;
        }
        .items-table tbody td {
            border-bottom: 0.5pt solid #e7e5e4;
            padding: 2.8mm 1.5mm;
            vertical-align: top;
        }
        .num {
            text-align: right;
            font-family: dejavusansmono, monospace;
            white-space: nowrap;
        }
        .item-code {
            font-family: dejavusansmono, monospace;
            font-size: 8.5pt;
            font-weight: bold;
            color: #292524;
        }
        .item-desc {
            font-weight: bold;
            font-size: 9.5pt;
            color: #1c1917;
        }
        .item-specs {
            font-size: 8pt;
            color: #57534e;
            padding-top: 0.8mm;
        }
        .bom-wrap {
            margin-top: 1.8mm;
            padding-left: 2.5mm;
            border-left: 1.2pt solid #d6d3d1;
        }
        .bom-table {
            width: 100%;
            border-collapse: collapse;
        }
        .bom-table td {
            border: none !important;
            padding: 0.4mm 0 !important;
            font-size: 7.5pt;
            color: #57534e;
        }
        .bom-code {
            font-family: dejavusansmono, monospace;
            color: #44403c;
        }
        .bom-qty {
            text-align: right;
            font-family: dejavusansmono, monospace;
            white-space: nowrap;
            color: #44403c;
            padding-left: 4mm !important;
        }
        .totals-table {
            width: 100%;
            margin-top: 4mm;
            border-collapse: collapse;
        }
        .totals-box {
            border-top: 1.5pt solid #1c1917;
            padding-top: 2.5mm;
            font-size: 11pt;
            font-weight: bold;
            color: #1c1917;
        }
        .notes-box {
            margin-top: 5mm;
            padding: 3mm 4mm;
            background-color: #fafaf9;
            border: 0.6pt solid #e7e5e4;
            font-size: 8pt;
            color: #44403c;
        }
        .footer-wrap {
            border-top: 0.6pt solid #d6d3d1;
            padding-top: 2.5mm;
        }
        .footer-terms {
            font-size: 7.2pt;
            color: #78716c;
            line-height: 1.45;
        }
        .footer-right {
            text-align: right;
            vertical-align: bottom;
            white-space: nowrap;
            padding-left: 6mm;
        }
        .footer-page {
            font-family: dejavusansmono, monospace;
            font-size: 7.8pt;
            font-weight: bold;
            color: #44403c;
        }
        .footer-printed {
            font-family: dejavusansmono, monospace;
            font-size: 7pt;
            color: #a8a29e;
            padding-top: 0.5mm;
        }
    </style>
</head>
<body>
    <!-- Repeating Page Header -->
    <htmlpageheader name="cbvhHeader">
        <div class="header-wrap">
            <table class="header-table">
                <tr>
                    <td style="vertical-align: middle;">
                        <div class="brand-title">CBVH JEWELRY</div>
                        <div class="brand-sub">Showroom Quotation &amp; Product Specification</div>
                    </td>
                    <td style="text-align: right; vertical-align: middle; padding-right: 3mm;">
                        <div class="quote-label">Quotation</div>
                        <div class="quote-no">{{ $quote->draft_no }}</div>
                        @if($quote->bc_quote_no)
                            <div class="quote-meta" style="font-family: dejavusansmono, monospace;">BC Ref: {{ $quote->bc_quote_no }}</div>
                        @endif
                        <div class="quote-meta">Date: {{ $quote->created_at->timezone('Asia/Phnom_Penh')->format('d M Y') }}</div>
                    </td>
                    <td style="width: 17mm; text-align: right; vertical-align: middle;">
                        <barcode code="{{ $quote->draft_no }}" type="QR" size="0.65" error="M" disableborder="1" />
                    </td>
                </tr>
            </table>
        </div>
    </htmlpageheader>

    <!-- Repeating Page Footer -->
    <htmlpagefooter name="cbvhFooter">
        <div class="footer-wrap">
            <table class="footer-table">
                <tr>
                    <td class="footer-terms">
                        <div><strong>Terms:</strong> Prices are indicative as of {{ $quote->created_at->timezone('Asia/Phnom_Penh')->format('d M Y') }} and subject to gold/stone market fluctuation and final customization specifications.</div>
                        <div>Please present this quotation reference (<strong>{{ $quote->draft_no }}</strong>) when confirming your purchase or custom order at the showroom.</div>
                    </td>
                    <td class="footer-right">
                        <div class="footer-page">Page {PAGENO} of {nbpg}</div>
                        <div class="footer-printed">Printed {{ now()->timezone('Asia/Phnom_Penh')->format('d-M-y, g:i A') }}</div>
                    </td>
                </tr>
            </table>
        </div>
    </htmlpagefooter>

    <!-- Customer & Sales Consultant (Page 1 only) -->
    <table class="info-table">
        <tr>
            <td style="width: 55%;">
                <div class="label-xs">Prepared For</div>
                <div style="font-size: 11pt; font-weight: bold; color: #1c1917; padding-top: 1mm;">{{ $quote->customer_name ?: 'Valued Customer' }}</div>
                @if($quote->customer_phone)
                    <div style="font-size: 8.5pt; color: #57534e;">Tel: {{ $quote->customer_phone }}</div>
                @endif
                @if($quote->customer_no)
                    <div style="font-size: 8pt; color: #78716c; font-family: dejavusansmono, monospace;">Customer ID: {{ $quote->customer_no }}</div>
                @endif
            </td>
            <td style="width: 45%; text-align: right;">
                <div class="label-xs">Sales Consultant</div>
                <div style="font-size: 10pt; font-weight: bold; color: #1c1917; padding-top: 1mm;">{{ $quote->user?->name }}</div>
                @if($quote->user?->bc_salesperson_code)
                    <div style="font-size: 8pt; color: #78716c; font-family: dejavusansmono, monospace;">Rep Code: {{ $quote->user->bc_salesperson_code }}</div>
                @endif
                @if($quote->is_custom_order)
                    <div style="font-size: 7.5pt; font-weight: bold; color: #44403c; padding-top: 1mm;">[Custom Order Inquiry]</div>
                @endif
            </td>
        </tr>
    </table>

    <!-- Itemized Table (Strictly Price & Material Only — NO COST) -->
    @php
        $hideItemPrice = !empty($hideItemPrice);
        $showBomPrice = !empty($showBomPrice);
        $bomGrandTotal = 0;
    @endphp
    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 6%;">#</th>
                <th style="width: 17%;">Item Code</th>
                <th style="width: {{ $hideItemPrice ? '71%' : '45%' }};">Description &amp; Material / Specifications</th>
                <th style="width: 6%; text-align: right;">Qty</th>
                @if(!$hideItemPrice)
                    <th style="width: 13%; text-align: right;">Unit Price</th>
                    <th style="width: 13%; text-align: right;">Amount</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach($quote->items as $idx => $item)
            <tr style="page-break-inside: avoid;">
                <td style="color: #78716c;">{{ $idx + 1 }}</td>
                <td class="item-code">{{ $item->item_no }}</td>
                <td>
                    <div class="item-desc">{{ $item->description }}</div>
                    @if($item->material_specs)
                        <div class="item-specs">{{ $item->material_specs }}</div>
                    @endif
                    @php
                        $materialBom = collect($item->bom_components ?? [])->filter(fn ($c) => ($c['type'] ?? 'Item') !== 'Resource' && !str_starts_with(strtoupper((string) ($c['no'] ?? '')), 'SRV'))->values();
                    @endphp
                    @if($materialBom->isNotEmpty())
                        <div class="bom-wrap">
                            <table class="bom-table">
                                @foreach($materialBom as $comp)
                                @php
                                    $cQty = (float) ($comp['quantity_per'] ?? 0);
                                    $cPrice = (float) ($comp['unit_price'] ?? 0);
                                    $cTotal = $cQty * $cPrice;
                                    $bomGrandTotal += (float) $item->quantity * $cTotal;
                                @endphp
                                <tr>
                                    <td><span class="bom-code">{{ $comp['no'] ?? '' }}</span> &middot; {{ $comp['description'] ?? '' }}</td>
                                    <td class="bom-qty">{{ rtrim(rtrim(number_format($cQty, 3), '0'), '.') }} {{ $comp['uom'] ?? '' }}</td>
                                    @if($showBomPrice)
                                        <td class="bom-qty" style="width: 28mm; color: #1c1917;">${{ number_format($cPrice, 2) }} &rarr; <strong>${{ number_format($cTotal, 2) }}</strong></td>
                                    @endif
                                </tr>
                                @endforeach
                            </table>
                        </div>
                    @endif
                </td>
                <td class="num">{{ rtrim(rtrim(number_format((float) $item->quantity, 2), '0'), '.') }}</td>
                @if(!$hideItemPrice)
                    <td class="num">${{ number_format((float) $item->unit_price, 2) }}</td>
                    <td class="num" style="font-weight: bold;">${{ number_format($item->line_total, 2) }}</td>
                @endif
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Totals -->
    @if(!$hideItemPrice || $showBomPrice)
    <table class="totals-table" style="page-break-inside: avoid;">
        @if(!$hideItemPrice)
        <tr>
            <td style="width: 62%;"></td>
            <td class="totals-box" style="width: 24%;">Estimated Total (USD)</td>
            <td class="totals-box num" style="width: 14%;">${{ number_format($quote->subtotal, 2) }}</td>
        </tr>
        @endif
        @if($showBomPrice)
        <tr>
            <td style="width: 62%;"></td>
            <td style="width: 24%; padding-top: 2mm; font-size: 9pt; color: #57534e; font-weight: bold; {{ $hideItemPrice ? 'border-top: 1.5pt solid #1c1917;' : '' }}">BOM Materials Total (USD)</td>
            <td class="num" style="width: 14%; padding-top: 2mm; font-size: 9.5pt; font-weight: bold; color: #1c1917; {{ $hideItemPrice ? 'border-top: 1.5pt solid #1c1917;' : '' }}">${{ number_format($bomGrandTotal, 2) }}</td>
        </tr>
        @endif
    </table>
    @endif

    @if($quote->notes)
    <div class="notes-box" style="page-break-inside: avoid;">
        <div class="label-xs" style="color: #57534e; padding-bottom: 1mm;">Notes</div>
        <div>{!! nl2br(e($quote->notes)) !!}</div>
    </div>
    @endif
</body>
</html>

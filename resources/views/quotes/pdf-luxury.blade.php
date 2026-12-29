<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
        @page {
            size: A4 portrait;
            margin-top: 38mm;
            margin-bottom: 24mm;
            margin-left: 12mm;
            margin-right: 12mm;
            margin-header: 8mm;
            margin-footer: 8mm;
            header: html_cbvhLuxuryHeader;
            footer: html_cbvhLuxuryFooter;
        }
        body {
            font-family: dejavuserif, khmeros, serif;
            color: #292524;
            font-size: 9.5pt;
            line-height: 1.42;
        }
        .header-table, .footer-table, .info-table, .items-table, .sig-table {
            width: 100%;
            border-collapse: collapse;
        }
        .header-banner {
            background-color: #1c1917;
            color: #fafaf9;
            padding: 4mm 5mm;
            border-bottom: 2.5pt solid #b8893c;
        }
        .brand-title {
            font-size: 18pt;
            font-weight: bold;
            letter-spacing: 3pt;
            color: #f5edd9;
        }
        .brand-sub {
            font-family: dejavusans, khmeros, sans-serif;
            font-size: 7.5pt;
            letter-spacing: 1.2pt;
            text-transform: uppercase;
            color: #d6c39c;
            padding-top: 1mm;
        }
        .quote-pill {
            font-family: dejavusans, sans-serif;
            font-size: 7pt;
            font-weight: bold;
            letter-spacing: 1.5pt;
            color: #e9d8b0;
            text-transform: uppercase;
        }
        .quote-no {
            font-family: dejavusansmono, monospace;
            font-size: 11.5pt;
            font-weight: bold;
            color: #ffffff;
            padding-top: 0.5mm;
        }
        .quote-meta {
            font-family: dejavusans, sans-serif;
            font-size: 7.8pt;
            color: #d6d3d1;
        }
        .qr-frame {
            background-color: #ffffff;
            padding: 1mm;
            border: 1pt solid #b8893c;
        }
        .info-card {
            background-color: #fbf8f1;
            border: 0.7pt solid #e9d8b0;
            border-left: 2.5pt solid #b8893c;
            padding: 3.5mm 4.5mm;
            margin-bottom: 4.5mm;
        }
        .label-gold {
            font-family: dejavusans, sans-serif;
            font-size: 7pt;
            font-weight: bold;
            letter-spacing: 1pt;
            color: #9c6f2a;
            text-transform: uppercase;
        }
        .items-table thead th {
            background-color: #f5edd9;
            border-top: 1pt solid #b8893c;
            border-bottom: 1.2pt solid #9c6f2a;
            padding: 2.2mm 2mm;
            font-family: dejavusans, sans-serif;
            font-size: 7.5pt;
            font-weight: bold;
            letter-spacing: 0.7pt;
            color: #5c3f14;
            text-transform: uppercase;
            text-align: left;
        }
        .items-table tbody td {
            border-bottom: 0.5pt solid #e7e0d2;
            padding: 3mm 2mm;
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
            color: #7d5620;
        }
        .item-desc {
            font-weight: bold;
            font-size: 9.5pt;
            color: #1c1917;
        }
        .item-specs {
            font-family: dejavusans, khmeros, sans-serif;
            font-size: 8pt;
            color: #57534e;
            padding-top: 0.8mm;
        }
        .bom-wrap {
            margin-top: 2mm;
            padding: 1.5mm 2.5mm;
            background-color: #fdfbf7;
            border-left: 1.5pt solid #d4af6a;
        }
        .bom-table {
            width: 100%;
            border-collapse: collapse;
        }
        .bom-table td {
            border: none !important;
            padding: 0.45mm 0 !important;
            font-family: dejavusans, khmeros, sans-serif;
            font-size: 7.5pt;
            color: #57534e;
        }
        .bom-code {
            font-family: dejavusansmono, monospace;
            color: #7d5620;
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
            margin-top: 4.5mm;
            border-collapse: collapse;
        }
        .totals-box {
            background-color: #fbf8f1;
            border-top: 1.5pt solid #b8893c;
            border-bottom: 1.5pt solid #1c1917;
            padding: 2.8mm 3mm;
            font-size: 11pt;
            font-weight: bold;
            color: #1c1917;
        }
        .notes-box {
            margin-top: 4.5mm;
            padding: 3mm 4mm;
            background-color: #fbf8f1;
            border: 0.6pt solid #e9d8b0;
            font-family: dejavusans, khmeros, sans-serif;
            font-size: 8pt;
            color: #44403c;
        }
        .sig-table {
            margin-top: 10mm;
        }
        .sig-line {
            border-top: 0.7pt solid #a8a29e;
            padding-top: 1.5mm;
            font-family: dejavusans, sans-serif;
            font-size: 7.5pt;
            color: #78716c;
            text-align: center;
        }
        .footer-wrap {
            border-top: 1pt solid #b8893c;
            padding-top: 2.5mm;
        }
        .footer-terms {
            font-family: dejavusans, khmeros, sans-serif;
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
            color: #7d5620;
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
    <!-- Repeating Luxury Header -->
    <htmlpageheader name="cbvhLuxuryHeader">
        <div class="header-banner">
            <table class="header-table">
                <tr>
                    <td style="vertical-align: middle;">
                        <div class="brand-title">CBVH JEWELRY</div>
                        <div class="brand-sub">Fine Jewelry Showroom &middot; Official Quotation</div>
                    </td>
                    <td style="text-align: right; vertical-align: middle; padding-right: 3.5mm;">
                        <div class="quote-pill">Quotation Reference</div>
                        <div class="quote-no">{{ $quote->draft_no }}</div>
                        @if($quote->bc_quote_no)
                            <div class="quote-meta" style="font-family: dejavusansmono, monospace;">BC Ref: {{ $quote->bc_quote_no }}</div>
                        @endif
                        <div class="quote-meta">Issued: {{ $quote->created_at->timezone('Asia/Phnom_Penh')->format('d M Y') }}</div>
                    </td>
                    <td style="width: 17mm; text-align: right; vertical-align: middle;">
                        <div class="qr-frame">
                            <barcode code="{{ $quote->draft_no }}" type="QR" size="0.62" error="M" disableborder="1" />
                        </div>
                    </td>
                </tr>
            </table>
        </div>
    </htmlpageheader>

    <!-- Repeating Luxury Footer -->
    <htmlpagefooter name="cbvhLuxuryFooter">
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

    <!-- Customer & Consultant Card (Page 1 only) -->
    <div class="info-card">
        <table class="info-table">
            <tr>
                <td style="width: 55%; vertical-align: top;">
                    <div class="label-gold">Prepared Exclusively For</div>
                    <div style="font-size: 11.5pt; font-weight: bold; color: #1c1917; padding-top: 1mm;">{{ $quote->customer_name ?: 'Valued Customer' }}</div>
                    @if($quote->customer_phone)
                        <div style="font-family: dejavusans, sans-serif; font-size: 8.5pt; color: #57534e;">Tel: {{ $quote->customer_phone }}</div>
                    @endif
                    @if($quote->customer_no)
                        <div style="font-size: 7.8pt; color: #78716c; font-family: dejavusansmono, monospace;">Customer ID: {{ $quote->customer_no }}</div>
                    @endif
                </td>
                <td style="width: 45%; text-align: right; vertical-align: top;">
                    <div class="label-gold">Jewelry Consultant</div>
                    <div style="font-size: 10pt; font-weight: bold; color: #1c1917; padding-top: 1mm;">{{ $quote->user?->name }}</div>
                    @if($quote->user?->bc_salesperson_code)
                        <div style="font-size: 7.8pt; color: #78716c; font-family: dejavusansmono, monospace;">Consultant Code: {{ $quote->user->bc_salesperson_code }}</div>
                    @endif
                    @if($quote->is_custom_order)
                        <div style="font-family: dejavusans, sans-serif; font-size: 7.5pt; font-weight: bold; color: #9c6f2a; padding-top: 1mm;">Bespoke / Custom Order Inquiry</div>
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <!-- Itemized Table -->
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
                <th style="width: {{ $hideItemPrice ? '71%' : '45%' }};">Piece &amp; Material Specifications</th>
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
                <td style="color: #9c6f2a; font-weight: bold;">{{ $idx + 1 }}</td>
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
                                        <td class="bom-qty" style="width: 28mm; color: #7d5620;">${{ number_format($cPrice, 2) }} &rarr; <strong>${{ number_format($cTotal, 2) }}</strong></td>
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
                    <td class="num" style="font-weight: bold; color: #1c1917;">${{ number_format($item->line_total, 2) }}</td>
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
            <td style="width: 58%;"></td>
            <td class="totals-box" style="width: 26%;">Estimated Total (USD)</td>
            <td class="totals-box num" style="width: 16%; color: #7d5620;">${{ number_format($quote->subtotal, 2) }}</td>
        </tr>
        @endif
        @if($showBomPrice)
        <tr>
            <td style="width: 58%;"></td>
            <td class="{{ $hideItemPrice ? 'totals-box' : '' }}" style="width: 26%; {{ $hideItemPrice ? '' : 'padding-top: 2mm; font-size: 9pt; color: #7d5620; font-weight: bold;' }}">BOM Materials Total (USD)</td>
            <td class="{{ $hideItemPrice ? 'totals-box' : '' }} num" style="width: 16%; {{ $hideItemPrice ? 'color: #7d5620;' : 'padding-top: 2mm; font-size: 9.5pt; font-weight: bold; color: #7d5620;' }}">${{ number_format($bomGrandTotal, 2) }}</td>
        </tr>
        @endif
    </table>
    @endif

    @if($quote->notes)
    <div class="notes-box" style="page-break-inside: avoid;">
        <div class="label-gold" style="padding-bottom: 1mm;">Showroom Notes</div>
        <div>{!! nl2br(e($quote->notes)) !!}</div>
    </div>
    @endif

    <!-- Signature Block -->
    <table class="sig-table" style="page-break-inside: avoid;">
        <tr>
            <td style="width: 36%; padding-top: 8mm;">
                <div class="sig-line">Customer Acknowledgement</div>
            </td>
            <td style="width: 28%;"></td>
            <td style="width: 36%; padding-top: 8mm;">
                <div class="sig-line">Sales Consultant ({{ $quote->user?->bc_salesperson_code ?: 'CBVH' }})</div>
            </td>
        </tr>
    </table>
</body>
</html>

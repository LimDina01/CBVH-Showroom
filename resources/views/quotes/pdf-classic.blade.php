<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
        @page {
            size: A4 portrait;
            margin-top: 32mm;
            margin-bottom: 66mm;
            margin-left: 10mm;
            margin-right: 9mm;
            margin-header: 6mm;
            margin-footer: 6mm;
            header: html_cbvhClassicHeader;
            footer: html_cbvhClassicFooter;
        }
        body {
            font-family: khmers1, khmersiemreap, segoeui, khmers1, khmersiemreap, sans-serif;
            color: #000000;
            font-size: 8pt;
            line-height: 1.38;
        }
        table {
            border-collapse: collapse;
        }
        .kh-muol {
            font-family: khmermuol, khmers1, khmersiemreap, serif;
            font-weight: normal;
        }
        .en-ui {
            font-family: segoeui, khmers1, khmersiemreap, sans-serif;
        }
        .header-table {
            width: 191mm;
        }
        .sales-quote-title {
            font-family: segoeui, dejavusans, sans-serif;
            font-size: 14pt;
            font-weight: bold;
            color: #000000;
            text-align: right;
            line-height: 1.1;
        }
        .page-counter {
            font-family: segoeui, dejavusans, sans-serif;
            font-size: 8pt;
            font-weight: bold;
            color: #000000;
            text-align: right;
            padding-top: 1.5mm;
        }
        /* Exact RDL HeaderTable widths: 37.50 | 45.67 | 1.90 | 30.22 | 74.11 = 189.4mm */
        .meta-table {
            width: 190mm;
            table-layout: fixed;
            margin-bottom: 5.5mm;
            font-family: timesnewroman, khmers1, khmersiemreap, serif;
            font-size: 8pt;
        }
        .meta-table td {
            padding: 0.65mm 0.8mm;
            vertical-align: top;
            line-height: 1.3;
        }
        .meta-label {
            color: #000000;
            white-space: nowrap;
        }
        .meta-val {
            color: #000000;
        }
        .meta-kh {
            font-family: khmers1, khmersiemreap, timesnewroman, sans-serif;
        }
        /* Exact RDL proportions using percentages summing to 100% (191mm) */
        .items-table {
            width: 100%;
            table-layout: fixed;
        }
        .items-table thead th.lane-spacer {
            border-bottom: none;
            padding: 0;
        }
        .items-table thead th {
            border-bottom: 1.2pt solid #000000;
            padding: 0 0.5mm 1.5mm 0.5mm;
            font-family: khmermuol, khmers1, khmersiemreap, serif;
            font-size: 7pt;
            font-weight: normal;
            color: #000000;
            text-align: left;
            vertical-align: bottom;
            white-space: nowrap;
            line-height: 1.4;
        }
        .items-table tbody td.lane-spacer {
            padding: 0;
            border: none;
        }
        .items-table tbody td {
            padding: 0.85mm 0.5mm;
            vertical-align: top;
            font-family: segoeui, khmers1, khmersiemreap, sans-serif;
            font-size: 8pt;
            line-height: 1.32;
        }
        .items-table tbody td.desc-cell {
            font-family: segoeui, khmers1, khmersiemreap, sans-serif;
            padding-left: 1.5mm;
        }
        .items-table tbody td.remark-cell {
            font-family: segoeui, khmers1, khmersiemreap, sans-serif;
            font-size: 7.5pt;
            text-align: left;
            padding-left: 1mm;
            padding-right: 0.5mm;
        }
        .num {
            text-align: right;
            white-space: nowrap;
        }
        .center {
            text-align: center;
            white-space: nowrap;
        }
        /* Page 1 only photo block aligned on exact same baseline as បរិយាយ */
        .photo-page1-wrap {
            position: absolute;
            top: 72.3mm;
            left: 10mm;
            width: 36.5mm;
        }
        .photo-title {
            font-family: khmermuol, khmers1, khmersiemreap, serif;
            font-size: 7pt;
            font-weight: normal;
            color: #000000;
            line-height: 1.4;
            padding-bottom: 3mm;
        }
        .items-table tbody tr.summary-line td {
            border-top: 1pt solid #000000;
            padding-top: 1.8mm !important;
            padding-bottom: 1.2mm !important;
            font-family: segoeui, khmers1, khmersiemreap, sans-serif;
            font-weight: bold;
            font-size: 8pt;
        }
        .items-table tbody tr.summary-line td.lane-spacer {
            border-top: none !important;
        }
        .items-table tbody tr.summary-sub td {
            padding-top: 1mm !important;
            padding-bottom: 1mm !important;
            font-family: segoeui, khmers1, khmersiemreap, sans-serif;
            font-weight: bold;
            font-size: 8pt;
        }
        .items-table tbody td.kh-sum {
            font-family: khmermuol, khmers1, khmersiemreap, serif !important;
            font-weight: normal !important;
            font-size: 7pt !important;
        }
        .footer-table {
            width: 191mm;
            table-layout: fixed;
        }
        .terms-table {
            width: 100%;
            border-collapse: collapse;
        }
        .terms-heading {
            font-family: khmers1, khmersiemreap, khmeros, sans-serif;
            color: #ee0000;
            font-size: 8pt;
            font-weight: normal;
            line-height: 1.4;
            padding-top: 1.2mm;
            padding-bottom: 1.2mm;
        }
        .terms-line {
            font-family: khmers1, khmersiemreap, khmeros, sans-serif;
            color: #000000;
            font-size: 7.7pt;
            line-height: 1.5;
            padding-bottom: 1.1mm;
        }
        .sig-table {
            border-collapse: collapse;
            width: 18mm;
            margin: 0 auto;
        }
        .sig-text {
            font-family: khmermuol, khmers1, khmersiemreap, serif;
            font-size: 8pt;
            font-weight: normal;
            color: #000000;
            text-align: center;
            padding-bottom: 1.2mm;
            border-bottom: 1pt solid #000000;
            white-space: nowrap;
        }
    </style>
</head>
<body>
    @php
        $hideItemPrice = !empty($hideItemPrice);
        $showBomPrice = !empty($showBomPrice);
        $logoPath = file_exists(public_path('images/cbvh-logo.png'))
            ? public_path('images/cbvh-logo.png')
            : public_path('images/cbvh-logo.jpg');
        $quoteRef = $quote->bc_quote_no ?: $quote->draft_no;

        $grandTotal = 0.0;
        $firstPhoto = null;
        foreach ($quote->items as $it) {
            if (!empty($itemPhotos[$it->item_no])) {
                $firstPhoto = $itemPhotos[$it->item_no];
                break;
            }
        }
    @endphp

    <!-- Repeating Classic Header (Logo Left, Sales Quote + Page X of Y Right) -->
    <htmlpageheader name="cbvhClassicHeader">
        <table class="header-table">
            <tr>
                <td style="width: 57mm; vertical-align: top; padding-left: 1.5mm;">
                    @if(file_exists($logoPath))
                        <img src="{{ $logoPath }}" style="height: 23.5mm; width: auto;" alt="CBVH Logo">
                    @else
                        <div style="font-size: 16pt; font-weight: bold; color: #8c6239;">CBVH JEWELRY</div>
                    @endif
                </td>
                <td style="vertical-align: top; text-align: right; padding-top: 2mm;">
                    <div class="sales-quote-title">Sales Quote</div>
                    <div class="page-counter">Page {PAGENO} of {nbpg}</div>
                </td>
            </tr>
        </table>
    </htmlpageheader>

    <!-- Repeating Classic Footer (Exact Khmer Terms Left + Double-Underlined អ្នកទិញ / អ្នកលក់ Right) -->
    <htmlpagefooter name="cbvhClassicFooter">
        <table class="footer-table">
            <tr>
                <td style="width: 120mm; vertical-align: bottom; padding-right: 4mm;">
                    <table class="terms-table">
                        <tr><td class="terms-heading" style="padding-top: 0;">លក្ខខ័ណ្ឌលក់</td></tr>
                        <tr><td class="terms-line">- ពេជ្រខាត10% គ្រឿងបរទេសខាត20% ត្បូងធម្មជាតិខាត30%</td></tr>
                        <tr><td class="terms-line">- មាសលឿង&amp;ឈូកទិញចូលវិញទឹក70% &nbsp;មាសសទិញចូលវិញទឹក60%</td></tr>
                        <tr><td class="terms-line">- ពែក្ស ត្បូងធម្មតា គុជ និល មិនទទួលទិញចូលវិញទេ</td></tr>
                        <tr><td class="terms-line">- លក្ខខ័ណ្ឌខាងលើនេះកំណត់ត្រឹមរយៈពេល 5ឆ្នាំគិតពីថ្ងៃចេញវិក្កយបត្រ បើលើសពីនោះតម្លៃពេជ្រ ត្បូង<br>និងគ្រឿងបរទេស លក់វិញគិតតាមការចរចារ។</td></tr>
                        <tr><td class="terms-heading">លក្ខខ័ណ្ឌបញ្ចុះតម្លៃបន្ថែមពេលទិញគ្រឿងថ្មី</td></tr>
                        <tr><td class="terms-line">- គ្រឿងទិញថ្មី ឬ គ្រឿងបរទេសតម្លៃលើស ឬ ស្មើគ្រឿងចាស់បានលក់ បញ្ចុះបន្ថែម5%លើពេជ្រ<br>ត្បូងក្នុងគ្រឿងចាស់បានលក់ ឬគ្រឿងបរទេសបានលក់។</td></tr>
                        <tr><td class="terms-line" style="padding-bottom: 0;">- គ្រឿងទិញថ្មី ឬ គ្រឿងបរទេសតម្លៃតិចជាងគ្រឿងចាស់បានលក់ បញ្ចុះបន្ថែម5%លើពេជ្រ<br>ត្បូងក្នុងគ្រឿងថ្មីបានទិញ ឬ គ្រឿងបរទេសបានទិញ។</td></tr>
                    </table>
                </td>
                <td style="width: 71mm; vertical-align: bottom; padding-bottom: 18mm;">
                    <table style="width: 100%; table-layout: fixed;">
                        <tr>
                            <td style="width: 12mm;"></td>
                            <td style="width: 22mm; text-align: center;">
                                <table class="sig-table">
                                    <tr><td class="sig-text">អ្នកទិញ</td></tr>
                                </table>
                            </td>
                            <td style="width: 15mm;"></td>
                            <td style="width: 22mm; text-align: center;">
                                <table class="sig-table">
                                    <tr><td class="sig-text">អ្នកលក់</td></tr>
                                </table>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </htmlpagefooter>

    <!-- Customer & Company Metadata Block (Page 1 only, exact RDL HeaderTable column widths) -->
    <table class="meta-table">
        <tr>
            <td class="meta-label" style="width: 37.5mm;">Bill-to Customer No.</td>
            <td class="meta-val" style="width: 45.67mm;">{{ $quote->customer_no ?: '' }}</td>
            <td style="width: 1.9mm;"></td>
            <td class="meta-label" style="width: 30.22mm;">Company Name:</td>
            <td class="meta-val" style="width: 74.11mm;">CBVH</td>
        </tr>
        <tr>
            <td class="meta-label">Customer Name:</td>
            <td class="meta-val meta-kh">{{ $quote->customer_name ?: 'Valued Customer' }}</td>
            <td></td>
            <td class="meta-label">Address:</td>
            <td class="meta-val"># A10-A15 , St. Berng Kok Development Area R1, Village 1</td>
        </tr>
        <tr>
            <td class="meta-label">Customer Name 2:</td>
            <td class="meta-val"></td>
            <td></td>
            <td class="meta-label" style="font-weight: bold;">Quote No.</td>
            <td class="meta-val" style="font-weight: bold;">{{ $quoteRef }}</td>
        </tr>
        <tr>
            <td class="meta-label">Posting Group</td>
            <td class="meta-val">Domestic Customers</td>
            <td></td>
            <td class="meta-label">External Doc No.</td>
            <td class="meta-val">{{ $quote->draft_no }}</td>
        </tr>
        <tr>
            <td class="meta-label">Phone No.</td>
            <td class="meta-val">{{ $quote->customer_phone ?: '' }}</td>
            <td></td>
            <td class="meta-label">Sale Person Name</td>
            <td class="meta-val">{{ $quote->user?->name ?: 'Seller' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Date</td>
            <td class="meta-val">{{ $quote->created_at->timezone('Asia/Phnom_Penh')->format('d F Y') }}</td>
            <td></td>
            <td class="meta-label">Sales Person Phone No.</td>
            <td class="meta-val"></td>
        </tr>
        <tr>
            <td class="meta-label">Note</td>
            <td class="meta-val" colspan="4">{{ $quote->notes ?: '' }}</td>
        </tr>
    </table>

    <!-- Page 1 Only: Left Photo Block (No black line above image, aligned with បរិយាយ header baseline) -->
    <div class="photo-page1-wrap">
        <div class="photo-title">រូបភាព</div>
        @if($firstPhoto && file_exists($firstPhoto))
            <img src="{{ $firstPhoto }}" style="width: 36.5mm; height: 36.5mm; object-fit: contain;" alt="Item">
        @endif
    </div>

    <!-- Main Body: Right Item/BOM Table (Exact RDL proportions including Remark 1 column) -->
    <table class="items-table">
        <thead>
            <tr>
                <th class="lane-spacer" style="width: 21%;">&nbsp;</th>
                @if(!$hideItemPrice || $showBomPrice)
                    <th style="width: 20%;">បរិយាយ</th>
                    <th style="width: 6.8%;">&nbsp;</th>
                    <th style="width: 6.3%; text-align: center;">បរិមាណ</th>
                    <th style="width: 5.9%; text-align: center;">ឯកតា</th>
                    <th style="width: 9.2%; text-align: right;">តំលៃ$</th>
                    <th style="width: 10%; text-align: right;">បញ្ចុះតំលៃ%</th>
                    <th style="width: 9.8%; text-align: right;">បញ្ចុះតំលៃ$</th>
                    <th style="width: 11%; text-align: right;">សរុប$</th>
                @else
                    <th style="width: 55%;">បរិយាយ</th>
                    <th style="width: 9%;">&nbsp;</th>
                    <th style="width: 8%; text-align: center;">បរិមាណ</th>
                    <th style="width: 7%; text-align: center;">ឯកតា</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @php
                $rows = [];
                foreach ($quote->items as $item) {
                    $materialBom = collect($item->bom_components ?? [])
                        ->filter(fn ($c) => ($c['type'] ?? 'Item') !== 'Resource' && !str_starts_with(strtoupper((string) ($c['no'] ?? '')), 'SRV'))
                        ->values();

                    $resourceBom = collect($item->bom_components ?? [])
                        ->filter(fn ($c) => ($c['type'] ?? '') === 'Resource' || str_starts_with(strtoupper((string) ($c['no'] ?? '')), 'SRV'))
                        ->values();

                    $hasBomPrices = $showBomPrice && $materialBom->isNotEmpty();
                    $itemPriceShown = !$hideItemPrice && !$hasBomPrices;
                    $itemLineTotal = (float) $item->line_total;

                    if ($itemPriceShown) {
                        $grandTotal += $itemLineTotal;
                    }

                    $rows[] = [
                        'desc' => $item->description,
                        'remark' => trim((string) ($item->remark ?? '')),
                        'qty' => (float) $item->quantity,
                        'uom' => $item->unit_of_measure ?: 'PCS',
                        'price' => $itemPriceShown ? (float) $item->unit_price : null,
                        'disc_pct' => $itemPriceShown ? '' : null,
                        'disc_amt' => $itemPriceShown ? 0 : null,
                        'total' => $itemPriceShown ? $itemLineTotal : null,
                        'is_parent' => true,
                    ];

                    foreach ($materialBom as $comp) {
                        $cQty = (float) ($comp['quantity_per'] ?? 0) * (float) $item->quantity;
                        $cPrice = (float) ($comp['unit_price'] ?? 0);
                        $cTotal = $cQty * $cPrice;

                        if ($hasBomPrices) {
                            $grandTotal += $cTotal;
                        }

                        $rows[] = [
                            'desc' => ($comp['description'] ?? '') ?: ($comp['no'] ?? ''),
                            'remark' => trim((string) ($comp['remark'] ?? '')),
                            'qty' => $cQty,
                            'uom' => $comp['uom'] ?? 'PCS',
                            'price' => $hasBomPrices ? $cPrice : null,
                            'disc_pct' => $hasBomPrices ? '' : null,
                            'disc_amt' => $hasBomPrices ? 0 : null,
                            'total' => $hasBomPrices ? $cTotal : null,
                            'is_parent' => false,
                        ];
                    }

                    // Combined Resource / Service line (ឈ្នួលសរុប | 1 | TME) matching BC Classic report
                    if ($resourceBom->isNotEmpty()) {
                        $srvTotal = $resourceBom->sum(fn ($r) => (float) ($r['quantity_per'] ?? 1) * (float) ($r['unit_price'] ?? 0)) * (float) $item->quantity;
                        if ($hasBomPrices && $srvTotal > 0) {
                            $grandTotal += $srvTotal;
                        }

                        $rows[] = [
                            'desc' => 'ឈ្នួលសរុប',
                            'remark' => '',
                            'qty' => (float) $item->quantity,
                            'uom' => 'TME',
                            'price' => ($hasBomPrices && $srvTotal > 0) ? ($srvTotal / max(1, (float) $item->quantity)) : null,
                            'disc_pct' => ($hasBomPrices && $srvTotal > 0) ? '' : null,
                            'disc_amt' => ($hasBomPrices && $srvTotal > 0) ? 0 : null,
                            'total' => ($hasBomPrices && $srvTotal > 0) ? $srvTotal : null,
                            'is_parent' => false,
                        ];
                    }
                }
            @endphp

            @foreach($rows as $row)
                @php
                    // Wrap long unbroken English item codes cleanly at 22 chars & break long UGM/CTM Khmer descriptions after code
                    $rawDesc = $row['desc'];
                    if (!preg_match('/[\x{1780}-\x{17FF}]/u', $rawDesc) && strlen($rawDesc) > 24 && !str_contains($rawDesc, ' ')) {
                        $safeDesc = nl2br(e(wordwrap(preg_replace('/\(/', ' (', $rawDesc, 1), 22, "\n", true)));
                    } elseif (preg_match('/^([A-Z]{2,5}\d+)\s+(.+)$/u', $rawDesc, $dm) && mb_strlen($rawDesc) > 20) {
                        $safeDesc = e($dm[1]) . '<br>' . e($dm[2]);
                    } else {
                        $safeDesc = e($rawDesc);
                    }
                @endphp
                <tr>
                    <td class="lane-spacer" style="width: 21%;">&nbsp;</td>
                    <td class="desc-cell" style="{{ $row['is_parent'] ? 'padding-top: 2mm;' : '' }}{{ preg_match('/[\x{1780}-\x{17FF}]/u', $rawDesc) ? ' font-family: khmers1, khmersiemreap, segoeui, sans-serif;' : '' }}">
                        {!! $safeDesc !!}
                    </td>
                    <td class="remark-cell" style="{{ $row['is_parent'] ? 'padding-top: 2mm;' : '' }}">
                        {{ $row['remark'] }}
                    </td>
                    <td class="center">{{ rtrim(rtrim(number_format($row['qty'], 3), '0'), '.') }}</td>
                    <td class="center">{{ $row['uom'] }}</td>
                    @if(!$hideItemPrice || $showBomPrice)
                        <td class="num">{{ $row['price'] !== null ? number_format($row['price'], 2) : '' }}</td>
                        <td class="num">{{ $row['disc_pct'] ?? '' }}</td>
                        <td class="num">{{ $row['disc_amt'] !== null ? '0' : '' }}</td>
                        <td class="num">{{ $row['total'] !== null ? number_format($row['total'], 2) : '' }}</td>
                    @endif
                </tr>
            @endforeach

            @if(!$hideItemPrice || $showBomPrice)
                <tr class="summary-line">
                    <td class="lane-spacer"></td>
                    <td colspan="6" class="kh-sum">សរុប</td>
                    <td class="num">0.00</td>
                    <td class="num">{{ number_format($grandTotal, 2) }}</td>
                </tr>
                <tr class="summary-sub">
                    <td class="lane-spacer"></td>
                    <td colspan="7" class="num kh-sum">បញ្ចុះតំលៃបន្ថែម :</td>
                    <td class="num">0.00</td>
                </tr>
                <tr class="summary-sub">
                    <td class="lane-spacer"></td>
                    <td colspan="7" class="num kh-sum">តំលៃចុងក្រោយ :</td>
                    <td class="num">{{ number_format($grandTotal, 2) }}</td>
                </tr>
            @endif
        </tbody>
    </table>
</body>
</html>

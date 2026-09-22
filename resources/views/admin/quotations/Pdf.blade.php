@php
    // Scale the ENTIRE document's font sizes / spacing based on how many
    // items there are — a short list gets bigger, more spacious text so
    // the page doesn't look empty; a long list shrinks everything down so
    // it still comfortably fits on one page.
    $itemCount = $quotation->items->count();

    if ($itemCount <= 4) {
        $m = 1.3;    // few items -> big & spacious
    } elseif ($itemCount <= 7) {
        $m = 1.12;
    } elseif ($itemCount <= 12) {
        $m = 1.0;    // baseline (the size everything was originally tuned at)
    } elseif ($itemCount <= 18) {
        $m = 0.92;   // 13-18 items -> gently compact, still easy to read
    } else {
        $m = 0.85;   // 19+ items -> fully compact
    }

    $px = function ($base) use ($m) {
        return round($base * $m, 1) . 'px';
    };

    // Header
    $companyNameSize     = $px(15);
    $companyTaglineSize  = $px(9.5);
    $companyRightSize    = $px(9);
    $logoMaxWidth        = $px(70);
    $logoMaxHeight       = $px(60);
    $headerDividerMargin = $px(6) . ' 0 ' . $px(10);

    // Title
    $docTitleSize   = $px(15);
    $docTitleMargin = '0 0 ' . $px(10);

    // To / meta block
    $infoGridSize = $px(10.5);

    // Subject + intro
    $subjectSize   = $px(10.5);
    $subjectMargin = $px(10) . ' 0 ' . $px(8);
    $introSize     = $px(10.5);
    $introMargin   = '0 0 ' . $px(10);

    // Item table
    $tableFontSize     = $px(10);
    $tableFootFontSize = $px(10.5);
    $tableHeadPad      = $px(4) . ' ' . $px(7);
    $tableCellPad      = $px(3.5) . ' ' . $px(7);
    $tableFootPad      = $px(5) . ' ' . $px(7);

    // Terms
    $termsMarginTop   = $px(10);
    $termsTitleSize   = $px(10.5);
    $termsTitleMargin = '0 0 ' . $px(4);
    $termsBodySize    = $px(10);
    $termLabelWidth   = $px(75);

    // Closing / signature / footer
    $closingSize    = $px(10.5);
    $closingMargin  = $px(12) . ' 0 ' . $px(6);
    $sigTableMargin = $px(34) . ' 0 ' . $px(16);
    $sigLabelSize   = $px(10);
    $footerSize     = $px(9);
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Quotation {{ $quotation->quotation_no }}</title>
    <style>
        @page { margin: {{ ($forPdf ?? false) ? '18px 30px' : '10mm 12mm 6mm 12mm' }}; }

        * { box-sizing: border-box; }

        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 11px;
            color: #1A1A1A;
            margin: 0;
        }

        body.screen {
            background: #E9EBEF;
            padding: 34px 14px 60px;
        }

        table { border-collapse: collapse; width: 100%; }

        /* ---- Toolbar (screen only) ---- */
        .toolbar {
            max-width: 800px;
            margin: 0 auto 16px;
            text-align: right;
        }

        .toolbar button {
            background: #14448A;
            color: #fff;
            border: none;
            padding: 10px 22px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
        }

        @media print {
            .toolbar { display: none; }
            /* Strip the on-screen "paper card" decoration (padding, shadow,
               gray backdrop) only when actually printing, so the printed
               output is exactly as compact as the downloaded PDF and stays
               on a single page. */
            body.screen {
                background: #fff !important;
                padding: 0 !important;
            }
            body.screen .paper {
                padding: 0 !important;
                box-shadow: none !important;
                max-width: 190mm !important;
                margin: 0 auto !important;
            }
        }

        /* ---- The "paper" (screen chrome only — content itself stays plain) ---- */
        .paper {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
        }

        body.screen .paper {
            padding: 36px 42px;
            box-shadow: 0 12px 34px rgba(20, 30, 60, .14);
        }

        body.pdf .paper {
            padding: 0;
        }

        /* ---- Header ---- */
        .header-table { table-layout: fixed; }
        .header-table > tbody > tr > td { vertical-align: top; padding: 0; }
        .header-left { width: 58%; }
        .header-left-inner { width: 100%; }
        .header-left-inner td { vertical-align: top; padding: 0; }
        .logo-cell { width: 78px; padding-right: 12px !important; }
        .logo-cell img { max-width: {{ $logoMaxWidth }}; max-height: {{ $logoMaxHeight }}; }

        .company-name {
            font-size: {{ $companyNameSize }};
            font-weight: 700;
            color: #14448A;
            margin: 0 0 1px;
            letter-spacing: .1px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .company-tagline {
            font-style: italic;
            font-size: {{ $companyTaglineSize }};
            color: #333;
            margin: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .company-right {
            width: 42%;
            text-align: right;
            font-size: {{ $companyRightSize }};
            line-height: 1.5;
            color: #1A1A1A;
            padding-top: 3px !important;
            padding-left: 14px !important;
        }

        .company-right b { font-weight: 700; }

        .header-divider {
            border-top: 1.5px solid #14448A;
            margin: {{ $headerDividerMargin }};
        }

        /* ---- Doc title ---- */
        .doc-title {
            text-align: center;
            font-size: {{ $docTitleSize }};
            font-weight: 700;
            text-decoration: underline;
            margin: {{ $docTitleMargin }};
            color: #1A1A1A;
        }

        /* ---- To / Quotation meta two-column block ---- */
        .info-grid td { vertical-align: top; padding: 0; font-size: {{ $infoGridSize }}; line-height: 1.5; }
        .info-left { width: 62%; }
        .info-right { width: 38%; text-align: right; padding-left: 14px !important; }
        .info-grid .lbl { font-weight: 700; color: #1A1A1A; }
        .info-grid .val { color: #1A1A1A; font-weight: 400; }

        /* ---- Subject line ---- */
        .subject-line {
            margin: {{ $subjectMargin }};
            font-size: {{ $subjectSize }};
        }
        .subject-line .lbl { font-weight: 700; }
        .subject-line .val { color: #1A1A1A; font-weight: 400; }

        .intro-text { margin: {{ $introMargin }}; line-height: 1.5; font-size: {{ $introSize }}; }

        /* ---- Items table ---- */
        table.items {
            margin-top: 2px;
            border: 1px solid #888;
        }

        table.items thead th {
            background: #F2F2F2;
            border: 1px solid #888;
            padding: {{ $tableHeadPad }};
            font-size: {{ $tableFontSize }};
            text-align: left;
            font-weight: 700;
        }

        table.items tbody td {
            border: 1px solid #888;
            padding: {{ $tableCellPad }};
            font-size: {{ $tableFontSize }};
        }

        table.items tfoot td {
            border: 1px solid #888;
            padding: {{ $tableFootPad }};
            font-weight: 700;
            background: #F2F2F2;
            font-size: {{ $tableFootFontSize }};
        }

        .text-right { text-align: right; }
        .text-center { text-align: center; }

        /* ---- Terms ---- */
        .terms { margin-top: {{ $termsMarginTop }}; }

        .terms .terms-title {
            font-weight: 700;
            text-decoration: underline;
            margin-bottom: {{ $termsTitleMargin }};
            font-size: {{ $termsTitleSize }};
        }

        .terms table td {
            padding: 1px 0;
            vertical-align: top;
            font-size: {{ $termsBodySize }};
        }

        .terms .term-label {
            width: {{ $termLabelWidth }};
            font-weight: 700;
        }

        .closing {
            margin: {{ $closingMargin }};
            line-height: 1.5;
            font-size: {{ $closingSize }};
        }

        /* ---- Signature block ---- */
        .signature-table {
            margin: {{ $sigTableMargin }};
        }

        .signature-table td {
            vertical-align: top;
            padding: 0;
        }

        .signature-cell {
            width: 220px;
            text-align: center;
        }

        .signature-cell .sig-line {
            border-top: 1px solid #1A1A1A;
            margin-bottom: 4px;
            height: 0;
        }

        .signature-cell .sig-label {
            font-size: {{ $sigLabelSize }};
            font-weight: 700;
            color: #1A1A1A;
        }

        /* ---- Bottom contact footer ---- */
        .brand-footer {
            border-top: 1px solid #ccc;
            padding-top: 6px;
            text-align: center;
            font-size: {{ $footerSize }};
            color: #444;
        }

        .brand-footer table {
            width: auto;
            margin: 0 auto;
        }

        .brand-footer table td {
            color: #444;
            vertical-align: middle;
            padding: 0;
            font-size: {{ $footerSize }};
        }

        .brand-footer .sep {
            padding: 0 10px;
            opacity: .5;
        }

        /* Signature + footer travel together, pinned to the bottom of every
           page — regardless of how much (or little) content is above them. */
        body.pdf .page-footer-group {
            position: fixed;
            bottom: -8px;
            left: 0;
            right: 0;
        }

        @media print {
            body.screen .page-footer-group {
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
            }
        }
    </style>
</head>
<body class="{{ ($forPdf ?? false) ? 'pdf' : 'screen' }}">

    @if(!($forPdf ?? false))
        <div class="toolbar">
            <button onclick="window.print()">🖨 Print / Save as PDF</button>
        </div>
    @endif

    @php
        // Defensive clean-up: some data has "Office:" (or a typo'd "ffice:")
        // already typed into the address field, which would double up with
        // the "Office:" label this template adds below. Strip it if present.
        $officeAddress = trim($setting->company_address ?? '');
        $officeAddress = preg_replace('/^\s*o?ffice\s*:?\s*/i', '', $officeAddress);

        // Human-readable label per document type — drives both the big
        // centered title and the "___ No:" field on the right.
        $typeLabels = [
            'quotation' => 'Quotation',
            'invoice' => 'Invoice',
            'delivery_challan' => 'Delivery Challan',
        ];
        $docType = $quotation->type ?? 'quotation';
        $docTypeLabel = $typeLabels[$docType] ?? 'Quotation';

        // The "Dear Sir," greeting + intro paragraph only appears when this
        // quotation actually has one written for it; otherwise the whole
        // block is skipped.
        $introNote = trim($quotation->intro_note ?? '');
    @endphp

    <div class="paper">

        <!-- Header: logo + company info left, contact info right -->
        <table class="header-table">
            <tr>
                <td class="header-left">
                    <table class="header-left-inner">
                        <tr>
                            <td class="logo-cell">
                                @if(!empty($setting?->logo))
                                    <img src="{{ ($forPdf ?? false) ? Storage::disk('public')->path($setting->logo) : Storage::url($setting->logo) }}" alt="Logo">
                                @endif
                            </td>
                            <td>
                                <p class="company-name">{{ $setting->company_name ?? config('app.name') }}</p>
                                @if(!empty($setting?->company_tagline))
                                    <p class="company-tagline">{{ $setting->company_tagline }}</p>
                                @endif
                            </td>
                        </tr>
                    </table>
                </td>
                <td class="company-right">
                    @if(!empty($officeAddress))
                        <div><b>Office:</b> {{ $officeAddress }}</div>
                    @endif
                    @if(!empty($setting?->company_phone))
                        <div><b>Cell:</b> {{ $setting->company_phone }}</div>
                    @endif
                    @if(!empty($setting?->company_email))
                        <div><b>Email:</b> {{ $setting->company_email }}</div>
                    @endif
                </td>
            </tr>
        </table>

        <div class="header-divider"></div>

        <div class="doc-title">{{ $docTypeLabel }}</div>

        <!-- To / Quotation meta -->
        <table class="info-grid">
            <tr>
                <td class="info-left">
                    <div>To,</div>
                    <div><span class="lbl">Name:</span> <span class="val">{{ $quotation->client_name }}</span></div>
                    @if($quotation->client_attn)
                        <div><span class="lbl">Kind Attn:</span> <span class="val">{{ $quotation->client_attn }}</span></div>
                    @endif
                    @if($quotation->client_designation)
                        <div><span class="lbl">Designation:</span> <span class="val">{{ $quotation->client_designation }}</span></div>
                    @endif
                    @if($quotation->client_phone)
                        <div><span class="lbl">Mobile:</span> <span class="val">{{ $quotation->client_phone }}</span></div>
                    @endif
                    @if($quotation->client_email)
                        <div><span class="lbl">Email:</span> <span class="val">{{ $quotation->client_email }}</span></div>
                    @endif
                    @if($quotation->client_address)
                        <div><span class="lbl">Office Address:</span> <span class="val">{{ $quotation->client_address }}</span></div>
                    @endif
                    @if($quotation->site_address)
                        <div><span class="lbl">Site Address:</span> <span class="val">{{ $quotation->site_address }}</span></div>
                    @endif
                </td>
                <td class="info-right">
                    <div><span class="lbl">{{ $docTypeLabel }} No:</span> <span class="val">{{ $quotation->quotation_no }}</span></div>
                    <div><span class="lbl">Date:</span> <span class="val">{{ $quotation->quotation_date->format('d/m/Y') }}</span></div>
                </td>
            </tr>
        </table>

        @if($quotation->subject)
            <div class="subject-line"><span class="lbl">Subject:</span> <span class="val">{{ $quotation->subject }}</span></div>
        @endif

        @if(!empty($introNote))
            <p class="intro-text">
                Dear Sir,<br>
                {{ $introNote }}
            </p>
        @endif

        <table class="items">
            <thead>
                <tr>
                    <th style="width:32px;">SL</th>
                    <th>Description</th>
                    <th style="width:65px;" class="text-center">Qty</th>
                    @if($docType !== 'delivery_challan')
                        <th style="width:85px;" class="text-right">Unit Price</th>
                        <th style="width:95px;" class="text-right">Total Price</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach ($quotation->items as $item)
                    <tr>
                        <td class="text-center">{{ $item->sl_no }}</td>
                        <td>{{ $item->description }}</td>
                        <td class="text-center">{{ rtrim(rtrim(number_format($item->qty, 2), '0'), '.') }} {{ $item->unit }}</td>
                        @if($docType !== 'delivery_challan')
                            <td class="text-right">{{ number_format($item->unit_price, 2) }}</td>
                            <td class="text-right">{{ number_format($item->total_price, 2) }}</td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
            @if($docType !== 'delivery_challan')
                <tfoot>
                    <tr>
                        <td colspan="4" class="text-right">Total Amount</td>
                        <td class="text-right">{{ number_format($quotation->grand_total, 2) }}</td>
                    </tr>
                </tfoot>
            @endif
        </table>

        <div class="terms">
            <div class="terms-title">TERMS &amp; CONDITIONS:</div>
            <table>
                @if($quotation->terms_validity)
                    <tr><td class="term-label">Validity:</td><td>Our offer will remain valid for a period of {{ $quotation->terms_validity }}</td></tr>
                @endif
                @if($quotation->terms_delivery)
                    <tr><td class="term-label">Delivery:</td><td>{{ $quotation->terms_delivery }}</td></tr>
                @endif
                @if($quotation->terms_payment)
                    <tr><td class="term-label">Payment:</td><td>{{ $quotation->terms_payment }}</td></tr>
                @endif
            </table>
        </div>

        @if(!empty(trim($quotation->closing_note ?? '')))
            <p class="closing">{!! nl2br(e($quotation->closing_note)) !!}</p>
        @endif

        <div class="page-footer-group">
            <table class="signature-table">
                <tr>
                    <td></td>
                    <td class="signature-cell">
                        <div class="sig-line"></div>
                        <div class="sig-label">Authorized Signature</div>
                    </td>
                </tr>
            </table>

            @if(!empty($setting?->company_phone) || !empty($setting?->company_email) || !empty($setting?->company_website))
                <div class="brand-footer">
                    <table>
                        <tr>
                            @if(!empty($setting?->company_phone))
                                <td>Phone: {{ $setting->company_phone }}</td>
                            @endif
                            @if(!empty($setting?->company_email))
                                <td class="sep">|</td>
                                <td>Email: {{ $setting->company_email }}</td>
                            @endif
                            @if(!empty($setting?->company_website))
                                <td class="sep">|</td>
                                <td>Website: {{ $setting->company_website }}</td>
                            @endif
                        </tr>
                    </table>
                </div>
            @endif
        </div>

    </div>

</body>
</html>
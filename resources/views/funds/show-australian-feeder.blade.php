<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $fund->data['fund']['name'] ?? $fund->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;500;700&family=Merriweather:wght@300;400;700&display=swap" rel="stylesheet">
    @include('funds.partials.avenir-fonts')
    <style>
        /* =====================================================
           FOORD-HASSEN SHARIAH GLOBAL EQUITY FUND (878) FACT SHEET
           Cloned from show-global-equity.blade.php (877 Class R) —
           the two sheets share the Luxembourg sub-fund layout: the
           full-width PORTFOLIO STRUCTURE % sector bars with the
           change + variance columns, the grouped GEOGRAPHIC
           EQUITY EXPOSURE column chart, the three-series
           PORTFOLIO PERFORMANCE VS BENCHMARK chart, and the
           performance-fee sections on page 2.

           878 differences, per its Class R reference:
             - sidebar carries SHARIAH SUPERVISORY BOARD and a
               singular FUND MANAGER label
             - geographic chart runs to 60% and adds an Other column
             - performance chart ticks yearly (Jan 21 … Jan 26) and
               its benchmark is the MSCI AC World Islamic Index
             - performance table drops the 10 YRS column and the
               sterling/euro rows, and names the index row Benchmark
           ===================================================== */

        /* Foord Brand Colors — greys measured from the published reference PDF.
           Row greys fade in the order grey-1 (darkest) → grey-4 (lightest). */
        :root {
            --naartjie: #d25347;
            --naartjie-75: #dd7e75;
            --naartjie-50: #e9a9a3;
            --naartjie-20: #f6ddda;
            --dark-navy: #29363d;
            --dark-navy-70: #697277;
            --dark-navy-30: #bfc3c5;
            --dark-navy-15: #dfe1e2;
            --dark-navy-10: #e9ebec;
            --medium-grey: #9a9a9a;
            --light-grey: #cccccc;
            --dark-grey: #535353;
            --very-light-grey: #f4f4f4;
            --off-black: #313131;
            --white: #ffffff;
            --row-grey-0: #d4d4d4;
            --row-grey-1: #dddddd;
            --row-grey-2: #e6e6e6;
            --row-grey-3: #ebebeb;
            --row-grey-4: #f0f0f0;
            --light-blue: #7a9cb4;
            --mushroom: #e2cea4;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        @page {
            size: A4 portrait;
            margin: 0;
        }

        body {
            font-family: 'Avenir Next', 'Lato', -apple-system, sans-serif;
            font-size: 7.5pt;
            line-height: 1.2;
            color: #000;
            background: #e5e7eb;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
            -webkit-font-smoothing: antialiased;
        }

        /* === Page container (A4) === */
        .page-container {
            width: 210mm;
            margin: 0 auto;
        }

        /* Grey sidebar band 4mm→60mm, full page height (reference: white
           4mm strip on the left edge) — identical to the signed-off pages. */
        .page {
            width: 210mm;
            height: 297mm;
            max-height: 297mm;
            overflow: hidden;
            position: relative;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            background: linear-gradient(to right, var(--white) 4mm, var(--dark-navy-15) 4mm, var(--dark-navy-15) 60mm, var(--white) 60mm);
        }

        .page + .page { margin-top: 16px; }

        @media print {
            .no-print { display: none !important; }
            .page-break { page-break-before: always; }
            body { background: white; }
            .page { box-shadow: none; margin: 0 !important; page-break-inside: avoid; }
        }

        body.pdf-mode { background: white; }
        body.pdf-mode .page-container { margin: 0; }
        body.pdf-mode .page { box-shadow: none; }
        body.pdf-mode .page + .page { margin-top: 0; }

        /* =====================================================
           HEADER — badge 45.9 x 10.9mm at (9.05mm, 10mm); logo
           13mm tall, top 9mm, right 5.5mm (signed-off geometry).
           877 reference: the date badge is dark navy.
           ===================================================== */
        .header-row {
            position: relative;
            height: 26.5mm;
        }

        .date-badge {
            position: absolute;
            left: 9.05mm;
            top: 10mm;
            width: 45.9mm;
            height: 10.9mm;
            box-sizing: border-box;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: var(--dark-navy);
            color: #ffffff;
            font-family: 'Lato', 'Avenir Next', sans-serif;
            font-weight: 500;
            font-size: 10.4pt;
            letter-spacing: 0.01em;
            word-spacing: 0.3mm;
            text-align: center;
        }

        .header-logo {
            position: absolute;
            top: 9mm;
            right: 5.5mm;
            height: 13mm;
        }

        .foord-logo { height: 100%; width: auto; }

        /* =====================================================
           TITLE BANNER — 34mm tall, naartjie (877 reference);
           text inset 7.75mm, same as the signed-off navy banner.
           The 877 banner carries no class suffix — the share
           class lives in the sidebar (SHARE CLASS R).
           ===================================================== */
        .fund-banner {
            background-color: var(--naartjie);
            color: var(--white);
            height: 34mm;
            box-sizing: border-box;
            padding: 3.1mm 6mm 0 7.75mm;
            margin: 0;
            width: 100%;
        }

        /* The 880 name is the longest in the range; the reference sets it
           on one line 194.65mm wide, which needs a smaller type size than
           the shorter Luxembourg names take. */
        .fund-banner h1 {
            font-family: 'Avenir Next', 'Lato', sans-serif;
            font-weight: 500;
            font-size: 21.63pt;
            letter-spacing: 0.01em;
            text-transform: uppercase;
            white-space: nowrap;
            /* Card 369: standfirst baseline 6.14mm under the title's
               (reference 36.12 → 42.26mm). */
            margin: 0 0 1.29mm 0;
            line-height: 1.05;
        }

        .fund-banner .description {
            font-family: 'Merriweather', Georgia, serif;
            font-weight: 400;
            font-size: 9.06pt;
            /* 880 sets the standfirst on a looser 4.74mm pitch. */
            line-height: 13.43pt;
            letter-spacing: 0.01em;
            margin: 0;
            color: var(--white);
        }

        /* === Main body layout === */
        .main-body {
            display: flex;
            flex-direction: row;
            margin: 0;
            width: 100%;
            min-height: calc(297mm - 26.5mm - 34mm);
        }

        /* Sidebar — 60mm wide (grey band 4mm→60mm); text starts at x=8mm */
        .sidebar {
            width: 60mm;
            min-width: 60mm;
            max-width: 60mm;
            background-color: transparent;
            padding: 3.25mm 4mm 4mm 8mm;
            overflow: hidden;
        }

        /* 880 sidebar rhythm: 3.17mm between lines inside a section,
           4.53mm from a section's last line to the next heading — a tighter
           setting than 878's, and the MARKETING COMMUNICATION label is set
           at the same size as every other heading here. */
        .sidebar-section { margin-bottom: 1.36mm; }
        .sidebar-section:last-child { margin-bottom: 0; }

        .sidebar-section h3 {
            font-family: 'Avenir Next', 'Lato', sans-serif;
            font-weight: 500;
            font-size: 7.53pt;
            line-height: 8.99pt;
            letter-spacing: 0.01em;
            text-transform: uppercase;
            color: #000;
            margin: 0;
        }

        .sidebar-section p,
        .sidebar-section .sidebar-value {
            font-family: 'Avenir Next', 'Lato', sans-serif;
            font-weight: 400;
            font-size: 7.53pt;
            line-height: 8.99pt;
            letter-spacing: 0.01em;
            color: #000;
            margin: 0;
        }

        /* Equity indicator dots — inline SVG circles (border-radius spans
           rasterise as rounded rects in Chromium's print engine). */
        .equity-heading {
            display: flex;
            align-items: center;
            gap: 1.2mm;
            flex-wrap: nowrap;
        }

        .equity-indicator {
            display: inline-flex;
            gap: 0.33mm;
            align-items: center;
        }

        .equity-dot {
            width: 1.32mm;
            height: 1.32mm;
            display: inline-block;
            flex: 0 0 1.32mm;
            overflow: visible;
        }

        .equity-dot.filled circle { fill: var(--naartjie); }
        .equity-dot.empty circle { fill: var(--medium-grey); }

        /* === Content area — x=64mm → 204mm (140mm wide) === */
        .content-area {
            flex: 1;
            padding: 4.2mm 6mm 4mm 4mm;
            min-width: 0;
            overflow: hidden;
        }

        /* === Section headings — 7.5pt Avenir Next Medium, dark navy,
           per the signed-off balanced spec === */
        .section-heading {
            font-family: 'Avenir Next', 'Lato', sans-serif;
            font-weight: 500;
            font-size: 7.84pt;
            line-height: 9.4pt;
            letter-spacing: 0.02em;
            text-transform: uppercase;
            color: var(--dark-navy);
            /* The reference indents its headings ~1mm inside the table grid. */
            margin: 0 0 0.8mm 0.95mm;
        }

        .section-heading .title-suffix {
            font-size: inherit;
            font-weight: 500;
            color: var(--dark-navy);
            text-transform: none;
            letter-spacing: 0.01em;
        }

        .section-heading sup {
            font-size: 5pt;
            line-height: 0;
            vertical-align: baseline;
            position: relative;
            top: -0.35em;
        }

        .section-subtitle {
            font-family: 'Avenir Next', 'Lato', sans-serif;
            font-weight: 500;
            font-size: 7.5pt;
            line-height: 9pt;
            letter-spacing: 0.01em;
            color: var(--dark-navy);
            margin: -0.5mm 0 0.9mm 0;
        }

        /* === Two-column layout === */
        .two-col {
            display: flex;
            gap: 6mm;
            margin-bottom: 8.90mm;
        }

        .two-col .col-left { flex: 1; min-width: 0; }
        .two-col .col-right { flex: 1; min-width: 0; }
        /* Reference indents: the geographic heading at 65.24mm, the
           performance heading hard against its column at 137.10mm. */
        .two-col .col-left .section-heading { margin-left: 1.24mm; }
        .two-col .col-right .section-heading { margin-left: 0.10mm; }

        /* =====================================================
           PORTFOLIO STRUCTURE % — full-width sector bars with
           the quarterly change and benchmark variance columns
           (877 reference). Labels flush left, bars to ~55% of
           the content width, then the two right-aligned numeric
           columns beneath their two-line headers.
           ===================================================== */
        .ps-section { margin-bottom: 9.0mm; }

        /* Zenith ratings mark, centred under the sidebar (880 reference):
           top edge 4.05mm below the last baseline, after the 4pt section
           gap global-fixes adds (card 318). */
        .zenith-mark {
            margin-top: 2.0mm;
            text-align: center;
        }

        .zenith-mark img {
            display: block;
            margin: 0 auto;
            width: 24.1mm;
            height: auto;
        }

        /* The bold line the reference sets between the performance heading
           and its table. */
        .perf-disclaimer {
            font-family: 'Avenir Next', 'Lato', sans-serif;
            font-weight: 600;
            font-size: 7.52pt;
            line-height: 9.4pt;
            color: #000;
            padding-left: 1.54mm;
            margin: 0 0 0.19mm 0;
        }

        /* The reference leaves a deeper gap under the performance heading
           than under the other section headings. */
        .perf-block .section-heading { margin-bottom: 1.62mm; }

        .ps-header {
            display: flex;
            align-items: flex-start;
            margin-bottom: 1.85mm;
        }

        .ps-header .ps-header-title { flex: 1; }

        .ps-header .ps-header-col {
            font-family: 'Avenir Next', 'Lato', sans-serif;
            font-weight: 500;
            font-size: 7.84pt;
            line-height: 10.9pt;
            letter-spacing: 0.01em;
            color: var(--dark-navy);
            text-align: right;
        }

        .ps-header .ps-header-col sup {
            font-size: 5pt;
            line-height: 0;
            vertical-align: baseline;
            position: relative;
            top: -0.35em;
        }

        /* Column heads sit over their values: the change head right-aligns
           with the change numbers, the variance head with the variances. */
        .ps-header .ps-header-change { width: 26mm; padding-right: 2.15mm; }
        .ps-header .ps-header-variance { width: 30mm; padding-right: 1.2mm; }

        .ps-row {
            display: flex;
            align-items: center;
            gap: 1mm;
            font-family: 'Avenir Next', 'Lato', sans-serif;
            font-size: 8.03pt;
            /* Fixed 4.03mm rows (house bar spec: 3.05mm bars): the inline-block change columns would
               otherwise inflate the line box. */
            height: 4.03mm;
            line-height: 4.03mm;
            color: #000;
        }

        .ps-label {
            width: 35.3mm;
            text-align: left;
            padding-left: 1.2mm;
            padding-right: 1mm;
            flex-shrink: 0;
            font-weight: 400;
        }

        .ps-bar-container {
            flex: 0 0 36.2mm;
            height: 3.05mm;
            position: relative;
        }

        .ps-bar {
            height: 3.05mm;
            background-color: var(--naartjie);
        }

        .ps-bar.navy { background-color: var(--dark-navy); }

        .ps-value {
            width: 3.5mm;
            text-align: right;
            flex-shrink: 0;
            font-weight: 400;
        }

        /* The arrow and the number occupy fixed columns (reference: arrow
           right edge 163.95mm, number right edge 171.73mm) so a wider change
           value never pushes the arrow left. */
        .ps-change {
            flex: 1;
            text-align: right;
            padding-right: 9.3mm;
        }

        .ps-arrow { display: inline-block; line-height: 4.0mm; }

        .ps-change-value {
            display: inline-block;
            width: 7.75mm;
            line-height: 4.0mm;
            text-align: right;
        }

        .ps-variance {
            width: 22mm;
            text-align: right;
            flex-shrink: 0;
            padding-right: 1.2mm;
        }

        /* Reference arrows: black ▲ for up, steel-blue ▼ for down; the number
           stays black. Zero changes carry no arrow. */
        .change-up, .change-down { color: #000; }
        .change-up::before { content: '▲'; font-size: 5.75pt; color: #000; }
        .change-down::before { content: '▼'; font-size: 5.75pt; color: var(--light-blue); }

        /* =====================================================
           TABLES — signed-off styling: 1.1pt white separators,
           navy headers, right-aligned values, red total rows.
           ===================================================== */
        .table-wrapper {
            position: relative;
            margin-bottom: 2.6mm;
        }

        .foord-table {
            width: 100%;
            table-layout: fixed;
            border-collapse: separate;
            border-spacing: 1.1pt 1.1pt;
            /* Reference grid: the top 10 runs 64.43→203.62mm, the
               performance table 64.35→202.69mm. */
            margin-left: 0.06mm;
            margin-right: 0;
            font-size: 8.03pt;
        }

        .foord-table th {
            background-color: var(--dark-navy);
            color: var(--white);
            font-family: 'Avenir Next', 'Lato', sans-serif;
            font-weight: 500;
            font-size: 8.03pt;
            line-height: 8.9pt;
            letter-spacing: 0;
            text-transform: uppercase;
            text-align: right;
            padding: 0.6mm 1.4mm 0.6mm 1.5mm;
        }

        .foord-table th:first-child { text-align: left; }

        .foord-table td {
            background-color: var(--row-grey-2);
            font-family: 'Avenir Next', 'Lato', sans-serif;
            font-weight: 400;
            font-size: 8.03pt;
            line-height: 8.9pt;
            padding: 0.62mm 1.4mm 0.62mm 1.5mm;
            text-align: right;
            overflow: hidden;
        }

        .foord-table td:first-child { text-align: left; }

        /* Superscript markers sit tight against the label at a modest
           raise (877 reference). */
        .foord-table td sup, .foord-table th sup {
            font-size: 5pt;
            line-height: 0;
            vertical-align: baseline;
            position: relative;
            top: -0.25em;
            margin-left: 0.25mm;
        }

        .foord-table tr.total-row td {
            background-color: var(--naartjie);
            font-weight: 500;
            color: var(--white);
        }

        .foord-table tbody tr.highlight-row td {
            background-color: var(--naartjie-20);
            color: #000;
        }

        .foord-table tbody tr.highlight-row td:first-child {
            color: #000;
            font-weight: 400;
        }

        /* Spacer rows in the performance table — grey like the signed-off page */
        .foord-table tr.empty-row td {
            background-color: var(--row-grey-2) !important;
            padding: 0;
            height: 3.58mm;
            line-height: 3.58mm;
            font-size: 0;
        }

        /* Top 10 — column boundaries measured off the 880 reference:
           64.43 / 106.09 / 148.34 / 176.11 / 203.62mm. The whole block is
           set ~6% smaller than the Luxembourg sheets (its own Publisher
           text box), rows 3.56mm on a 4.15mm pitch. Uniform row grey. */
        .top10-table .foord-table {
            /* Card 430: right edge at 203.46mm, level with the logo and the
               other international sheets' tables (reference 203.62mm). */
            width: 139.44mm;
            margin-left: 0.14mm;
            font-size: 7.52pt;
        }
        .top10-table .foord-table td,
        .top10-table .foord-table th {
            font-size: 7.52pt;
            line-height: 8.34pt;
            padding-top: 0.45mm;
            padding-bottom: 0.45mm;
        }
        .top10-table .foord-table th {
            padding-top: 0.35mm;
            padding-bottom: 0.35mm;
        }
        .top10-table .foord-table td:first-child,
        .top10-table .foord-table th:first-child {
            width: 41.81mm;
            padding-left: 1.74mm;
        }
        .top10-table .foord-table td:nth-child(2),
        .top10-table .foord-table th:nth-child(2) {
            text-align: left;
            width: 41.98mm;
            padding-left: 1.5mm;
        }
        .top10-table .foord-table td:nth-child(3),
        .top10-table .foord-table th:nth-child(3) {
            text-align: left;
            width: 27.59mm;
            padding-left: 1.38mm;
        }
        .top10-table .foord-table td:nth-child(4),
        .top10-table .foord-table th:nth-child(4) {
            /* Client amend 2026-12-04: % OF FUND centred in its column,
               as on the 878 and the other international sheets (the 880
               reference sets it left). */
            text-align: center;
            padding-left: 1.09mm;
            padding-right: 1.09mm;
        }
        .top10-table .foord-table tbody tr td { background-color: var(--row-grey-2); }

        .top10-table { margin-bottom: 8.44mm; }
        .top10-table .foord-table { margin-top: 1.61mm; }

        /* Performance table — nine columns measured off the 880 reference:
           64.35 / 89.15 / 107.44 / 127.17 / 139.36 / 151.81 / 163.58 /
           175.01 / 187.62 / 202.69mm, header band 7.71mm on a 3.55mm
           two-line pitch, rows 3.81mm on a 4.23mm pitch. */
        .perf-table {
            /* Card 430: right edge at 203.46mm like the top 10 (the
               reference stopped this table short, at 202.69mm). */
            width: 139.73mm;
        }
        .perf-table th {
            font-size: 8.03pt;
            line-height: 10.06pt;
            text-align: right;
            padding: 0.65mm 1.15mm 0.1mm 1.15mm;
            vertical-align: bottom;
        }
        /* Card 365: header cells top-aligned, so the one-line YTD sits on
           the first header line rather than centred in the two-line band.
           Beats the global table-cell centring (partials/global-fixes). */
        .perf-table thead th { vertical-align: top !important; }
        .perf-table th:first-child {
            text-align: left;
            width: 24.91mm;
            padding-left: 1.23mm;
        }
        .perf-table th:nth-child(2) { width: 18.06mm; }
        .perf-table th:nth-child(3) { width: 19.41mm; }
        .perf-table th:nth-child(4) { width: 11.88mm; }
        .perf-table th:nth-child(5) { width: 12.14mm; }
        .perf-table th:nth-child(6) { width: 11.54mm; }
        .perf-table th:nth-child(7) { width: 11.21mm; }
        .perf-table th:nth-child(8) { width: 12.39mm; }
        .perf-table td {
            color: #000;
            font-size: 8.03pt;
            line-height: 8.5pt;
            padding: 0.555mm 1.15mm;
        }
        .perf-table td:first-child { padding-left: 1.23mm; }
        .perf-table th:last-child,
        .perf-table td:last-child { padding-right: 1.1mm; }
        /* The reference leaves a deeper band before the highest/lowest rows. */
        .perf-table tr.empty-row td { height: 4.28mm; line-height: 4.28mm; }
        /* Row greys fade down the table (877 reference): Fund pink,
           MSCI #d4d4d4, Peer group #dddddd, sterling/euro rows #e6e6e6,
           highest/lowest #f0f0f0. */
        .perf-table tbody tr td { background-color: var(--row-grey-1); }
        .perf-table tbody tr:nth-child(1) td { background-color: var(--naartjie-20); }
        .perf-table tbody tr:nth-child(2) td { background-color: var(--row-grey-0); }
        .perf-table tbody tr:nth-child(5) td,
        .perf-table tbody tr:nth-child(6) td { background-color: var(--row-grey-2); }
        .perf-table tbody tr:nth-child(4).empty-row td,
        .perf-table tbody tr:nth-child(7).empty-row td { background-color: var(--row-grey-3) !important; }
        .perf-table tbody tr:nth-child(8) td,
        .perf-table tbody tr:nth-child(9) td { background-color: var(--row-grey-4); }
        .perf-table tbody tr td.cell-empty { background-color: var(--white); }

        /* Annualised cost ratio — reference: three equal ~46.4mm columns,
           headers and values centred. The "— Performance" component row
           indents under TER — Basic (877 reference). */
        .cost-table .foord-table th:first-child,
        .cost-table .foord-table td:first-child {
            width: 51.34%;
            padding-left: 1.36mm;
        }
        .cost-table .foord-table th:nth-child(2),
        .cost-table .foord-table td:nth-child(2) { width: 24.45%; }
        .cost-table .foord-table th:not(:first-child),
        .cost-table .foord-table td:not(:first-child) { text-align: center; padding-right: 3.1mm; }
        .cost-table .foord-table th { font-size: 8.01pt; padding-top: 0.3mm; }
        .cost-table .foord-table td {
            font-size: 8.01pt;
            padding-top: 0.65mm;
            padding-bottom: 0.65mm;
        }
        .cost-table .foord-table td.indent-cell { padding-left: 7mm; }
        .cost-table .foord-table tr.total-row td {
            font-size: 8.01pt;
            font-weight: 500;
            padding-top: 0.65mm;
            padding-bottom: 0.45mm;
        }

        /* Performance fee examples — name col + four equal PERIOD columns,
           right-aligned values (877 reference); the accrual row carries a
           second [calculation] line per cell. */
        .pfe-table .foord-table th:first-child,
        .pfe-table .foord-table td:first-child {
            width: 33.0%;
            padding-left: 1.36mm;
        }
        .pfe-table .foord-table th { font-size: 6.96pt; padding-top: 0.4mm; padding-bottom: 0.1mm; }
        /* Reference: the two-line accrual row sets its label on the lower line. */
        .pfe-table .foord-table tbody tr:last-child td { vertical-align: bottom; }
        .pfe-table .foord-table td {
            font-size: 7.53pt;
            padding-top: 0.3mm;
            padding-bottom: 0.3mm;
        }
        .pfe-note {
            font-family: 'Lato', 'Avenir Next', sans-serif;
            font-weight: 400;
            font-size: 6.92pt;
            line-height: 8.4pt;
            letter-spacing: 0.01em;
            color: var(--dark-navy);
            margin: 0.6mm 0 0 0;
            /* Wraps a word earlier than the prose above it (reference). */
            padding-left: 2.2mm;
            padding-right: 2.5mm;
            text-indent: -2.2mm;
        }
        .pfe-note sup {
            font-size: 4.8pt;
            line-height: 0;
            vertical-align: baseline;
            position: relative;
            top: -0.3em;
        }

        /* === Charts === */
        /* Plot boxes measured off the reference: the geographic chart's 0%
           baseline lands at y=167.5mm, the performance chart's plot runs
           133.1mm to 172.0mm. */
        .chart-wrapper {
            height: 45mm;
            position: relative;
        }

        /* Card 376: the reviewer wants the 0% baseline level with the
           performance chart's 100 baseline (the reference has it 3mm
           higher), so the plot grows downwards by the 2.89mm difference. */
        .geo-wrapper { height: 44.26mm; }
        /* The reference sets the "100" axis label outside the column's left
           edge, so the canvas is widened into the gutter and the plot's left
           padding grows to match. */
        .perf-wrapper { height: 46.65mm; margin-left: -3mm; }
        .perf-wrapper .chart-ytitle { left: -6.65mm; }

        .chart-wrapper canvas {
            width: 100% !important;
            height: 100% !important;
        }

        .chart-ytitle {
            position: absolute;
            left: -10mm;
            top: 12.97mm;
            width: 22mm;
            text-align: center;
            transform: rotate(-90deg);
            font-family: 'Avenir Next', 'Lato', sans-serif;
            font-size: 6pt;
            color: #000;
            z-index: 2;
        }

        /* Card 415: the note number tops out just above the ascenders
           (0.43mm; reference 0.47mm) — vertical-align: super had it a full
           1mm clear of them. Whole px, as in partials/global-intl-fixes. */
        .chart-ytitle sup {
            font-size: 3.9pt;
            line-height: 0;
            vertical-align: baseline;
            position: relative;
            top: -4px;
        }

        /* Hairline swatches; legend text black as in the 880 reference (card 318). */
        /* The reference legends are left-aligned under their plots and wrap
           (the performance legend runs onto a second line). */
        .chart-legend {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-start;
            gap: 0.5mm 7.3mm;
            line-height: 2.6mm;
            margin-top: 1.4mm;
            font-family: 'Avenir Next', 'Lato', sans-serif;
            font-size: 6pt;
            color: #000;
        }

        .geo-legend { padding-left: 20.97mm; margin-top: 1.65mm; column-gap: 9.42mm; }
        .geo-legend span { gap: 2.23mm; }
        /* 880 sets all three keys on one line, hard left in the column. */
        .perf-legend { padding-left: 0.82mm; margin-top: 0.62mm; column-gap: 3.0mm; flex-wrap: nowrap; white-space: nowrap; }
        .perf-legend span { gap: 0.51mm; }

        .chart-legend span {
            display: flex;
            align-items: center;
            gap: 2.1mm;
        }

        /* Reference markers: the geographic key square is 1.71mm and sits
           2.23mm from its label; the performance key rule is 4.57mm and
           0.51mm from its label. */
        .legend-line {
            width: 4.57mm;
            height: 0.2mm;
            display: inline-block;
        }

        .legend-square {
            width: 1.71mm;
            height: 1.71mm;
            display: inline-block;
        }

        /* Card 415: each geographic key square is centred on the capitals
           of its label. Flex centring put it on the middle of the 2.6mm
           line box, which sits below the caps by an amount that depends on
           the font metrics (0.55mm on the Linux export). Sitting the square
           on the label's baseline and dropping it by half its overhang,
           (1.71mm − 0.708em cap height) / 2, holds it on the caps. The keys
           are SVG so they print at exactly 1.71mm: a CSS box is snapped to
           whole px and came out 6×7px on one key and 7×6px on the other. */
        .geo-legend > span { align-items: baseline; }
        .geo-legend .legend-square {
            display: block;
            position: relative;
            top: calc((1.71mm - 0.708em) / 2);
        }

        /* === Footnotes === */
        .footnote {
            font-family: 'Lato', 'Avenir Next', sans-serif;
            font-size: 6pt;
            line-height: 7.2pt;
            color: var(--dark-navy);
            letter-spacing: 0.01em;
        }

        /* =====================================================
           PAGE 2 — info sidebar (signed-off geometry: navy box
           45.7 x 11mm at (9.15mm, 10mm))
           ===================================================== */
        .info-sidebar {
            width: 60mm;
            min-width: 60mm;
            max-width: 60mm;
            background-color: transparent;
            padding: 0;
            overflow: hidden;
        }

        .important-info-header {
            background-color: var(--dark-navy);
            color: var(--white);
            height: 11mm;
            box-sizing: border-box;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 2mm;
            margin: 10mm 3.44mm 0 11.01mm;
            text-align: center;
        }

        .important-info-header h2 {
            font-family: 'Avenir Next', 'Lato', sans-serif;
            font-weight: 500;
            font-size: 7.85pt;
            line-height: 10.9pt;
            letter-spacing: 0.02em;
            text-transform: uppercase;
            margin: 0;
        }

        .info-sidebar-content { padding: 6.5mm 4.8mm 4mm 9mm; }

        /* Reference: 8.5pt Lato Light on a 3.18mm (9.02pt) leading */
        .info-sidebar-content p,
        .important-info-text {
            font-family: 'Lato', 'Avenir Next', sans-serif;
            font-weight: 300;
            font-size: 8.5pt;
            line-height: 9.02pt;
            letter-spacing: 0.01em;
            color: var(--dark-navy);
            margin: 0 0 1.1mm 0;
            text-align: left;
        }

        /* The reference's grey prose is a stack of Publisher text boxes of
           slightly different widths, so its second paragraph wraps a word
           earlier than any single CSS measure reproduces (the two candidate
           lines are 0.03mm apart here). The extra space below that paragraph
           holds every block after it at the reference's y. */
        .info-sidebar-content p:nth-of-type(2) { margin-bottom: 4.55mm; }
        .info-sidebar-content p:nth-of-type(3) { margin-bottom: 1.44mm; }
        /* Reference gap before the published-on line: 1.44mm of extra lead. */
        .info-sidebar-content p:nth-of-type(5) { margin-bottom: 1.64mm; }

        /* Trello 460 (global): URLs and email addresses take the type
           setting of the copy around them — no gold, no underline. */
        .ref-link {
            color: inherit;
            text-decoration: none;
        }

        .info-sidebar-content p:last-child { margin-bottom: 0; }

        /* === Page 2 content === */
        .page2-content {
            flex: 1;
            /* UNIT PRICING AND TRANSACTIONS lands at y=26.87mm; the main
               column spans x 65.24mm → 203.6mm (880 reference) */
            padding: 27.13mm 5.5mm 11.7mm 4.86mm;
            min-width: 0;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .page2-section { margin-bottom: 2.6mm; }

        /* The reference sets each page-2 block in its own Publisher text box,
           so the measured column width and leading differ per block. */
        .pfe-table.page2-section { margin-bottom: 3.5mm; }
        /* Reference block gaps: the unit-pricing text ends at y=42.00mm and
           MORE ABOUT opens at 58.09mm; MORE ABOUT ends at 103.99mm and NOTES
           opens at 126.09mm. */
        /* The unit-pricing block sits in a narrower Publisher text box than
           MORE ABOUT (its lines stop at 199.3mm, MORE ABOUT's at 203.6mm). */
        .page2-section.share-pricing { margin-bottom: 12.62mm; padding-right: 4.3mm; }
        /* Card 366: 6pt after each MORE ABOUT paragraph; the section's
           bottom margin gives the two gaps back so NOTES stays at 126.09mm. */
        .page2-section.more-about { margin-bottom: 14.40mm; }
        .page2-section.more-about .page2-body:not(:last-child) { margin-bottom: 6pt !important; }
        /* Links in the More About copy print naartjie (overrides card 460's
           inherit for this section only; the sidebar URL stays plain). */
        .page2-section.more-about .ref-link { color: var(--naartjie); }
        .page2-section.notes { padding-right: 0.8mm; }

        /* The reference's prose runs to x=204mm while its tables stop at
           203.2mm, so the tables pull back from the column's right edge. */
        .page2-content .foord-table { margin-left: -1.23mm; margin-right: 1.31mm; }

        .page2-heading {
            font-family: 'Avenir Next', 'Lato', sans-serif;
            font-weight: 500;
            font-size: 7.76pt;
            line-height: 9pt;
            letter-spacing: 0.02em;
            text-transform: uppercase;
            /* Card 216: black like the body text (reference) — the navy
               read lighter than the Regular body beneath it. */
            color: #000;
            margin: 0 0 1.2mm 0;
        }

        .page2-body {
            font-family: 'Avenir Next', 'Lato', sans-serif;
            font-weight: 400;
            font-size: 7.89pt;
            line-height: 9.84pt;
            letter-spacing: 0.01em;
            color: #000;
        }

        /* Card 216: notes are Avenir Next Regular 7.56pt black (reference),
           so the Medium NOTES heading stands out above them. */
        .page2-note {
            font-family: 'Avenir Next', 'Lato', sans-serif;
            font-weight: 400;
            font-size: 7.56pt;
            line-height: 10.28pt;
            letter-spacing: 0;
            color: #000;
            margin: 0;
            /* Hanging indent: wrapped lines align after the superscript */
            padding-left: 1.70mm;
            text-indent: -1.70mm;
        }

        .page2-note sup {
            font-size: 5pt;
            line-height: 0;
            vertical-align: baseline;
            position: relative;
            top: -0.3em;
        }

        /* === Footer — short naartjie rule, Merriweather body,
           Avenir Next Medium contact lines, all naartjie === */
        .footer-divider {
            margin-top: auto;
            padding-top: 6.07mm;
            border-top: none;
            position: relative;
        }

        .footer-divider::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 14.23mm;
            height: 0;
            border-top: 0.35mm solid var(--naartjie);
        }

        .footer-info {
            font-family: 'Merriweather', Georgia, serif;
            font-weight: 400;
            font-size: 8.1pt;
            line-height: 10.1pt;
            letter-spacing: 0.01em;
            color: var(--naartjie);
            margin: 0 0 3.50mm 0;
        }

        .footer-contact {
            font-family: 'Avenir Next', 'Lato', sans-serif;
            font-weight: 500;
            font-size: 7.9pt;
            line-height: 10.9pt;
            letter-spacing: 0.01em;
            color: var(--naartjie);
            position: relative;
            margin-top: 0;
        }

        /* The reference sets a shorter gap under the second footer line. */
        .footer-info + .footer-info { margin-bottom: 2.20mm; }

        .footer-contact p { margin: 0; }

        .footer-leaf {
            position: absolute;
            right: 4mm;
            top: 0;
            width: 11mm;
            height: auto;
        }

        /* =====================================================
           SCREEN CHROME (not printed)
           ===================================================== */
        .editable {
            cursor: text;
            transition: all 0.15s;
            min-height: 1em;
        }

        .editable:hover {
            background-color: rgba(245, 158, 11, 0.1);
            outline: 1px dashed #f59e0b;
            border-radius: 2px;
            padding: 1px 3px;
        }

        .editing {
            background-color: #fef3c7;
            outline: 2px solid #f59e0b;
            border-radius: 2px;
            padding: 1px 3px;
        }

        .edit-input {
            background: transparent;
            border: none;
            outline: none;
            width: 100%;
            font-family: inherit;
            font-size: inherit;
            font-weight: inherit;
            color: inherit;
            line-height: inherit;
            letter-spacing: inherit;
        }

        .notification {
            position: fixed;
            top: 1rem;
            right: 1rem;
            z-index: 50;
            transform: translateX(100%);
            transition: transform 0.3s ease-in-out;
        }
        .notification.show { transform: translateX(0); }

        .control-bar {
            background: var(--dark-navy);
            color: white;
            padding: 10px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 8px;
            margin: 12px 0;
        }

        .control-bar button,
        .control-bar a {
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.15s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-naartjie { background: var(--naartjie); color: white; border: none; cursor: pointer; }
        .btn-naartjie:hover { background: var(--naartjie-75); }
        .btn-grey { background: var(--dark-navy-70); color: white; border: 1px solid var(--dark-navy-30); }
        .btn-grey:hover { background: var(--dark-navy); }
        .btn-muted { background: var(--medium-grey); color: white; }
        .btn-muted:hover { background: var(--dark-grey); }
    </style>
    @include('funds.partials.global-fixes')
    @include('funds.partials.global-intl-fixes')
    @include('funds.partials.screen-centre')
</head>
<body class="@if(request()->has('pdf')) pdf-mode @endif" x-data="fundEditor()">
    <!-- Notification -->
    <div x-show="notification.show"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="transform translate-x-full"
         x-transition:enter-end="transform translate-x-0"
         x-transition:leave="transition ease-in duration-300"
         x-transition:leave-start="transform translate-x-0"
         x-transition:leave-end="transform translate-x-full"
         class="notification fixed top-4 right-4 z-50 max-w-sm">
        <div style="background: white; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); border: 1px solid #e5e7eb; padding: 12px 16px;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <svg x-show="notification.type === 'success'" style="width: 18px; height: 18px; color: #22c55e;" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <svg x-show="notification.type === 'error'" style="width: 18px; height: 18px; color: #ef4444;" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                </svg>
                <p style="font-size: 13px; font-weight: 500;" :style="notification.type === 'success' ? 'color: #166534' : 'color: #991b1b'" x-text="notification.message"></p>
            </div>
        </div>
    </div>

    <div class="page-container">
        <!-- Control Bar -->
        <div class="no-print control-bar" @if(request()->has('pdf')) style="display: none;" @endif>
            <div style="display: flex; align-items: center; gap: 12px;">
                <button @click="toggleEditMode()" class="btn-naartjie">
                    <span x-show="!editMode">Enable Edit Mode</span>
                    <span x-show="editMode">Disable Edit Mode</span>
                </button>
                <span x-show="editMode" style="color: var(--naartjie-50); font-size: 13px;">Edit mode active - Click any text to edit</span>
            </div>
            <div style="display: flex; align-items: center; gap: 8px;">
                <a href="{{ route('funds.edit', $fund) }}" class="btn-grey">
                    <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    Edit Fund
                </a>
                <a href="{{ route('funds.revisions', $fund) }}" class="btn-grey">
                    <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Revisions
                </a>
                <a href="{{ route('funds.pdf', $fund) }}" class="btn-naartjie">
                    <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Export PDF
                </a>
                <a href="{{ route('funds.index') }}" class="btn-muted">Back to Funds</a>
            </div>
        </div>

        <!-- ==================== PAGE 1 ==================== -->
        <div class="page">
            <!-- Header: navy date badge + logo (signed-off geometry) -->
            <div class="header-row">
                <div class="date-badge">
                    <span x-data="editableField('fund.date', '{{ $fund->data['fund']['date'] ?? $fund->updated_at->format('d F Y') }}')"
                          @click="editMode && startEdit()"
                          :class="editMode ? 'editable' : ''"
                          x-text="value"></span>
                </div>
                <div class="header-logo">
                    <img src="{{ $fund->data['fund']['logoUrl'] ?? '' }}" alt="Foord Logo" class="foord-logo">
                </div>
            </div>

            <!-- Fund Name Banner (naartjie; no class suffix — the share
                 class prints in the sidebar, 877 reference) -->
            <div class="fund-banner">
                @php
                    $fundName = $fund->data['fund']['name'] ?? $fund->name;
                    if (preg_match('/^(.+?)\s*[-—–]\s*(CLASS\s+[A-Z][0-9]*)$/iu', $fundName, $nameMatches)) {
                        $mainName = trim($nameMatches[1]);
                    } else {
                        $mainName = $fundName;
                    }
                @endphp
                <h1>
                    <span x-data="editableField('fund.name', '{{ addslashes($fund->data['fund']['name'] ?? $fund->name) }}', 'fundNameNoClass')"
                          @click="editMode && startEdit()"
                          :class="editMode ? 'editable' : ''">{{ mb_strtoupper($mainName) }}</span>
                </h1>
                <p class="description">
                    <span x-data="editableField('fund.description', '{{ addslashes($fund->data['fund']['description'] ?? '') }}')"
                          @click="editMode && startEdit()"
                          :class="editMode ? 'editable' : ''"
                          x-text="value"></span>
                </p>
            </div>

            @php
                // One-decimal display for percentage cells (reference shows
                // 15.0 / 3.0 …); strings and signed values pass through.
                $fmt = function ($v, int $dp = 1) {
                    if ($v === null || $v === '') return '';
                    if (is_string($v) && str_starts_with(ltrim($v), '+')) return $v;
                    if (is_numeric($v)) return number_format((float) $v, $dp);
                    return (string) $v;
                };
                // Bracketed qualifiers in section headings render smaller;
                // trailing superscript digits inside the brackets keep their
                // superscript treatment ("…ANNUALISED¹").
                $renderHeading = function (string $title): string {
                    // Card 430: a note number after the closing bracket moves
                    // inside it, and Unicode superscripts become <sup>.
                    $html = preg_replace(
                        '/\s*\(([^)]+)\)/u',
                        ' <span class="title-suffix">($1)</span>',
                        e(\App\Support\FactsheetText::supInsideBracket($title))
                    );

                    return \App\Support\FactsheetText::supDigits($html);
                };

                // URLs, email addresses and "[link text](https://…)" become
                // clickable .ref-link anchors (mirrored client-side by the
                // `linkify` display formatter).
                // Card 445: straight quotes print curly, like “Equity Trustees”.
                $linkify = function (string $text): string {
                    return \App\Support\FactsheetText::links(
                        e(\App\Support\FactsheetText::smartQuotes($text))
                    );
                };
            @endphp

            <!-- Main Body: Sidebar + Content -->
            <div class="main-body">
                <!-- Sidebar -->
                <div class="sidebar">
                    @if(isset($fund->data['sidebar']))
                        @php
                            $sidebar = $fund->data['sidebar'];
                            $classCode = $fund->class_code ?? '';
                            $labelMap = [
                                'marketingCommunication' => 'MARKETING COMMUNICATION',
                                'domicile' => 'DOMICILE',
                                'responsibleEntity' => 'RESPONSIBLE ENTITY',
                                'custodian' => 'CUSTODIAN',
                                'investmentManager' => 'INVESTMENT MANAGER',
                                'fundManagers' => 'FUND MANAGERS',
                                'distributionPartner' => 'DISTRIBUTION PARTNER',
                                'inceptionDate' => 'INCEPTION DATE',
                                'baseCurrency' => 'BASE CURRENCY',
                                'morningstarCategory' => 'MORNINGSTAR CATEGORY',
                                'benchmark' => 'BENCHMARK',
                                'typeOfShares' => 'TYPE OF SHARES',
                                'minimumSubscriptionAmount' => 'MINIMUM SUBSCRIPTION AMOUNT',
                                'subsequentSubscriptionAmount' => 'SUBSEQUENT SUBSCRIPTION AMOUNT',
                                'totalFundSize' => 'TOTAL PORTFOLIO SIZE',
                                // The feeder is a unit trust: units and a unit
                                // price quoted before the buy/sell spread.
                                'monthEndSharePrice' => "MONTH END UNIT PRICE EXCL BUY/\u{200B}SELL SPREAD",
                                'numberOfShares' => 'NUMBER OF UNITS',
                                'timeHorizon' => 'TIME HORIZON',
                                'fundFeatures' => 'FUND FEATURES',
                                // One fee row for the whole fund — the 880 sheet
                                // quotes no class in the label.
                                'fees' => 'FEES',
                                'isinNumber' => 'ISIN NUMBER',
                                'apirArsn' => 'APIR / ARSN:',
                            ];

                            // Display order per the 880 reference sidebar
                            $displayOrder = [
                                'marketingCommunication', 'domicile', 'responsibleEntity',
                                'custodian', 'investmentManager', 'fundManagers',
                                'distributionPartner', 'inceptionDate', 'baseCurrency',
                                'morningstarCategory', 'benchmark', 'typeOfShares',
                                'minimumSubscriptionAmount', 'subsequentSubscriptionAmount',
                                'totalFundSize', 'monthEndSharePrice', 'numberOfShares',
                                'timeHorizon', 'fundFeatures', 'fees', 'isinNumber', 'apirArsn',
                            ];
                        @endphp

                        @foreach ($displayOrder as $key)
                            @if(isset($sidebar[$key]))
                                @php
                                    $value = $sidebar[$key];
                                    $label = $labelMap[$key] ?? strtoupper(implode(' ', preg_split('/(?=[A-Z])/', $key, -1, PREG_SPLIT_NO_EMPTY)));
                                @endphp

                                @if ($key === 'marketingCommunication')
                                    {{-- Heading-only row; 880 sets it at the same size as
                                         the other sidebar headings (877/878 enlarge it). --}}
                                    <div class="sidebar-section">
                                        <h3>{{ $label }}</h3>
                                    </div>
                                @elseif (!is_array($value))
                                    <div class="sidebar-section">
                                        {{-- 877 reference: MINIMUM SUBSCRIPTION AMOUNT holds one
                                             line (SUBSEQUENT … wraps) --}}
                                        <h3 @if($key === 'minimumSubscriptionAmount') style="white-space: nowrap;" @endif>{{ $label }}</h3>
                                        <p>
                                            <span x-data="editableField('sidebar.{{ $key }}', '{!! addslashes($value) !!}')"
                                                  @click="editMode && startEdit()"
                                                  :class="editMode ? 'editable' : ''"
                                                  x-html="value"></span>
                                        </p>
                                    </div>
                                @elseif (is_array($value) && isset($value['description']))
                                    <div class="sidebar-section">
                                        <h3>{{ $label }}</h3>
                                        <p>
                                            <span x-data="editableField('sidebar.{{ $key }}.description', '{{ addslashes($value['description'] ?? '') }}')"
                                                  @click="editMode && startEdit()"
                                                  :class="editMode ? 'editable' : ''"
                                                  x-text="value"></span>
                                        </p>
                                    </div>
                                @endif
                            @endif
                        @endforeach
                    @endif

                    {{-- Zenith "APPROVED" ratings mark, centred under the
                         sidebar rows (880 reference). --}}
                    <div class="zenith-mark">
                        <img src="{{ asset('images/zenith-approved.png') }}" alt="Zenith Approved">
                    </div>
                </div>

                <!-- Content Area -->
                <div class="content-area">
                    <!-- Portfolio Structure % — full-width sector bars with
                         quarterly change + benchmark variance columns -->
                    @if(!empty($fund->data['mainContent']['sectorAllocation']['sectors']))
                        @php
                            $psData = $fund->data['mainContent']['sectorAllocation'];
                            $psSectors = $psData['sectors'];
                            // A sector the fund holds nothing in comes through the
                            // feed unnamed; where the reference still prints the row
                            // it is seeded static and appended here.
                            foreach (($psData['zeroWeightSectors'] ?? []) as $zeroRow) {
                                $psSectors[] = $zeroRow + ['value' => '-', 'change' => '-'];
                            }
                            // Bars are drawn at the reference's fixed scale
                            // (1.73mm per percentage point — measured across all
                            // twelve bars), not normalised to the largest holding.
                            $psBarScale = 1.73;
                        @endphp
                        <div class="ps-section">
                            <div class="ps-header">
                                <div class="ps-header-title">
                                    <h3 class="section-heading" style="margin-bottom: 0;">
                                        <span x-data="editableField('mainContent.sectorAllocation.title', '{{ addslashes($psData['title'] ?? 'PORTFOLIO STRUCTURE %') }}')"
                                              @click="editMode && startEdit()"
                                              :class="editMode ? 'editable' : ''"
                                              x-text="value"></span>
                                    </h3>
                                </div>
                                <div class="ps-header-col ps-header-change">
                                    <span x-data="editableField('mainContent.sectorAllocation.subtitle', '{{ addslashes($psData['subtitle'] ?? '') }}')"
                                          @click="editMode && startEdit()"
                                          :class="editMode ? 'editable' : ''"
                                          x-html="value.replace(/Change since\s*/, 'Change since<br>')"></span>
                                </div>
                                <div class="ps-header-col ps-header-variance">Variance to<br>MSCI ACWI<sup>5</sup></div>
                            </div>
                            <div>
                                @foreach ($psSectors as $rowIndex => $row)
                                    @php
                                        $changeNumber = trim(str_replace(['▲', '▼'], '', (string) ($row['change'] ?? '')));
                                        $isZeroChange = is_numeric($changeNumber) && (float) $changeNumber == 0.0;
                                        $changeClass = $isZeroChange ? '' : ((($row['direction'] ?? '') === 'up') ? 'change-up' : ((($row['direction'] ?? '') === 'down') ? 'change-down' : ''));
                                        // 880 reference: every bar is naartjie — the Cash
                                        // row is not picked out in navy as it is on 877/878.
                                        $barClass = 'ps-bar';
                                    @endphp
                                    <div class="ps-row">
                                        <span class="ps-label">
                                            <span x-data="editableField('mainContent.sectorAllocation.sectors.{{ $rowIndex }}.name', '{{ $row['name'] }}')"
                                                  @click="editMode && startEdit()"
                                                  :class="editMode ? 'editable' : ''"
                                                  x-text="value"></span>
                                        </span>
                                        <div class="ps-bar-container">
                                            <div class="{{ $barClass }}" style="width: {{ min(36.2, round((float) ($row['value'] ?? 0) * $psBarScale, 2)) }}mm;"></div>
                                        </div>
                                        <span class="ps-value">
                                            <span x-data="editableField('mainContent.sectorAllocation.sectors.{{ $rowIndex }}.value', '{{ $row['value'] ?? '' }}')"
                                                  @click="editMode && startEdit()"
                                                  :class="editMode ? 'editable' : ''"
                                                  x-text="value"></span>
                                        </span>
                                        <span class="ps-change">
                                            <span class="ps-arrow {{ $changeClass }}"></span><span class="ps-change-value">{{ $changeNumber }}</span>
                                        </span>
                                        <span class="ps-variance">
                                            <span x-data="editableField('mainContent.sectorAllocation.sectors.{{ $rowIndex }}.variance', '{{ $row['variance'] ?? '' }}')"
                                                  @click="editMode && startEdit()"
                                                  :class="editMode ? 'editable' : ''"
                                                  x-text="value"></span>
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Two-column: Geographic Equity Exposure chart + Performance chart -->
                    <div class="two-col">
                        <!-- Left: Geographic Equity Exposure (grouped column chart) -->
                        <div class="col-left">
                            @if(!empty($fund->data['mainContent']['assetAllocation']['geographicEquityExposure']))
                                <div>
                                    <h3 class="section-heading">GEOGRAPHIC EQUITY EXPOSURE<sup>5</sup></h3>
                                    <div class="chart-wrapper geo-wrapper">
                                        <canvas id="geoChart"></canvas>
                                    </div>
                                    <div class="chart-legend geo-legend">
                                        <span><svg class="legend-square" viewBox="0 0 1 1" aria-hidden="true"><rect width="1" height="1" style="fill: var(--naartjie);"/></svg> Fund</span>
                                        <span><svg class="legend-square" viewBox="0 0 1 1" aria-hidden="true"><rect width="1" height="1" style="fill: var(--dark-navy);"/></svg> MSCI ACWI</span>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Right: Portfolio Performance vs Benchmark -->
                        <div class="col-right">
                            @if(isset($fund->data['mainContent']['charts']))
                                <div>
                                    <h3 class="section-heading">
                                        <span x-data="editableField('mainContent.charts.title', '{{ $fund->data['mainContent']['charts']['title'] ?? 'PORTFOLIO PERFORMANCE VS BENCHMARK' }}')"
                                              @click="editMode && startEdit()"
                                              :class="editMode ? 'editable' : ''"
                                              x-text="value"></span>
                                    </h3>
                                    <div class="chart-wrapper perf-wrapper">
                                        <div class="chart-ytitle">Cash Value<sup>2</sup> (A$&rsquo;000)</div>
                                        <canvas id="performanceChart"></canvas>
                                    </div>
                                    {{-- Legend per the 880 reference: Fund red, the MSCI
                                         benchmark dark navy, the peer group steel blue —
                                         all three on one line (the reference legend reads
                                         "MSC AC World Index" [sic]). --}}
                                    <div class="chart-legend perf-legend">
                                        <span><span class="legend-line" style="background: var(--naartjie);"></span> Fund</span>
                                        <span><span class="legend-line" style="background: var(--dark-navy);"></span> MSC AC World Index</span>
                                        <span><span class="legend-line" style="background: var(--light-blue);"></span> Peer Group</span>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Top 10 Investments Table (full width) -->
                    @if(isset($fund->data['mainContent']['topInvestments']))
                        <div class="top10-table">
                            {{-- 880 sets this heading smaller than the other
                                 section headings (its own Publisher box). --}}
                            <h3 class="section-heading" style="font-size: 7.31pt;">
                                <span x-data="editableField('mainContent.topInvestments.title', '{{ $fund->data['mainContent']['topInvestments']['title'] }}')"
                                      @click="editMode && startEdit()"
                                      :class="editMode ? 'editable' : ''"
                                      x-text="value"></span>
                            </h3>
                            <div class="table-wrapper">
                                <table class="foord-table">
                                    <thead>
                                        <tr>
                                            @foreach ($fund->data['mainContent']['topInvestments']['headers'] as $index => $header)
                                                <th>{{ $header }}</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($fund->data['mainContent']['topInvestments']['rows'] as $rowIndex => $row)
                                            <tr>
                                                <td>
                                                    <span x-data="editableField('mainContent.topInvestments.rows.{{ $rowIndex }}.security', '{{ $row['security'] }}')"
                                                          @click="editMode && startEdit()"
                                                          :class="editMode ? 'editable' : ''"
                                                          x-text="value"></span>
                                                </td>
                                                <td>
                                                    {{-- 877 reference: the SECTOR column prints in
                                                         title case ("Health Care") while the feed and
                                                         the structure bars use sentence case. --}}
                                                    <span x-data="editableField('mainContent.topInvestments.rows.{{ $rowIndex }}.assetClass', '{{ $row['assetClass'] }}', 'top10Sector')"
                                                          @click="editMode && startEdit()"
                                                          :class="editMode ? 'editable' : ''">{{ str_replace('Healthcare', 'Health Care', ucwords($row['assetClass'])) }}</span>
                                                </td>
                                                <td>
                                                    <span x-data="editableField('mainContent.topInvestments.rows.{{ $rowIndex }}.market', '{{ $row['market'] }}')"
                                                          @click="editMode && startEdit()"
                                                          :class="editMode ? 'editable' : ''"
                                                          x-text="value"></span>
                                                </td>
                                                <td>{{ $fmt($row['percentage'] ?? '') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    <!-- Performance Table -->
                    @if(isset($fund->data['mainContent']['performanceTable']))
                        <div class="perf-block">
                            <h3 class="section-heading">
                                <span x-data="editableField('mainContent.performanceTable.title', '{!! addslashes($fund->data['mainContent']['performanceTable']['title']) !!}', 'headingSuffix')"
                                      @click="editMode && startEdit()"
                                      :class="editMode ? 'editable' : ''">{!! $renderHeading($fund->data['mainContent']['performanceTable']['title']) !!}</span>
                            </h3>
                            {{-- 880 reference: a bold line between the section
                                 heading and the table. --}}
                            <div class="perf-disclaimer">Past performance is not indicative of future performance.</div>
                            <div class="table-wrapper">
                                <table class="foord-table perf-table">
                                    <thead>
                                        <tr>
                                            @foreach ($fund->data['mainContent']['performanceTable']['headers'] as $index => $header)
                                                <th>
                                                    <span x-data="editableField('mainContent.performanceTable.headers.{{ $index }}', '{!! addslashes($header) !!}', 'supDigits')"
                                                          @click="editMode && startEdit()"
                                                          :class="editMode ? 'editable' : ''">{!! \App\Support\FactsheetText::supDigits($header) !!}</span>
                                                </th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {{-- Display rules: the import writes raw row names
                                             (Fund, Benchmark, Comparator 2); the fact sheet
                                             renames them with the footnote superscripts the
                                             880 reference carries. No highest/lowest rows. --}}
                                        @php
                                            $perfRowsRaw = $fund->data['mainContent']['performanceTable']['rows'];
                                            $perfColKeysGe = $fund->data['mainContent']['performanceTable']['columnKeys'] ?? [];
                                            $geNames = [
                                                'fund' => 'Fund<sup>4</sup>',
                                                'benchmark' => 'MSCI AC World',
                                                'comparator 2' => 'Peer group<sup>3</sup>',
                                            ];
                                            $geOrder = [
                                                ['fund', 'benchmark', 'comparator 2'],
                                            ];
                                            $rowsByKey = [];
                                            foreach ($perfRowsRaw as $i => $r) {
                                                $rowsByKey[strtolower(trim(strip_tags((string)($r['name'] ?? ''))))] = [$i, $r];
                                            }
                                        @endphp
                                        @foreach ($geOrder as $groupIndex => $group)
                                            @if ($groupIndex > 0)
                                                <tr class="empty-row"><td colspan="{{ count($fund->data['mainContent']['performanceTable']['headers']) }}"></td></tr>
                                            @endif
                                            @foreach ($group as $rowKey)
                                                @continue(!isset($rowsByKey[$rowKey]))
                                                @php [$rowIndex, $row] = $rowsByKey[$rowKey]; @endphp
                                                <tr class="{{ $rowKey === 'fund' ? 'highlight-row' : '' }}">
                                                    <td>{!! $geNames[$rowKey] !!}</td>
                                                    @foreach ($perfColKeysGe as $colKey)
                                                        @php
                                                            $cellValue = $row[$colKey] ?? '';
                                                            $cellDisplay = $colKey === 'cashValue' ? $cellValue : $fmt($cellValue);
                                                        @endphp
                                                        {{-- Empty cells render white in the reference --}}
                                                        <td class="{{ trim((string) $cellDisplay) === '' ? 'cell-empty' : '' }}">
                                                            <span x-data="editableField('mainContent.performanceTable.rows.{{ $rowIndex }}.{{ $colKey }}', '{{ $cellDisplay }}')"
                                                                  @click="editMode && startEdit()"
                                                                  :class="editMode ? 'editable' : ''"
                                                                  x-text="value"></span>
                                                        </td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            {{-- Footnotes render on page 2 under NOTES (877 reference). --}}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- ==================== PAGE 2 ==================== -->
        <div class="page page-break">
            <div class="main-body" style="min-height: 297mm;">
                <!-- Left Sidebar - Important Information -->
                @if(isset($fund->data['importantInfo']))
                    <div class="info-sidebar">
                        {{-- Navy header box mirrors the p1 date badge geometry --}}
                        <div class="important-info-header">
                            <h2>
                                <span x-data="editableField('importantInfo.title', '{{ $fund->data['importantInfo']['title'] }}')"
                                      @click="editMode && startEdit()"
                                      :class="editMode ? 'editable' : ''"
                                      x-text="value"></span>
                            </h2>
                        </div>
                        <div class="info-sidebar-content">
                            @foreach ($fund->data['importantInfo']['paragraphs'] as $index => $paragraph)
                                <p class="important-info-text">
                                    <span x-data="editableField('importantInfo.paragraphs.{{ $index }}', '{{ addslashes($paragraph) }}', 'linkify')"
                                          @click="editMode && ($event.preventDefault(), startEdit())"
                                          :class="editMode ? 'editable' : ''">{!! $linkify($paragraph) !!}</span>
                                </p>
                            @endforeach
                            {{-- The reference's grey prose is set as a stack of
                                 Publisher text boxes of slightly different widths, so
                                 one paragraph wraps a word earlier there than it can
                                 here; the extra leading holds the published-on line at
                                 the reference's y. --}}
                            <p class="important-info-text" style="margin-top: 0;">
                                <span x-data="editableField('importantInfo.publishedDate', '{{ $fund->data['importantInfo']['publishedDate'] }}')"
                                      @click="editMode && startEdit()"
                                      :class="editMode ? 'editable' : ''"
                                      x-text="value"></span>
                            </p>
                        </div>
                    </div>
                @endif

                <!-- Right Content -->
                <div class="page2-content">
                    <!-- Unit Pricing and Transactions -->
                    @if(isset($fund->data['page2Content']['sharePricing']))
                        <div class="page2-section share-pricing">
                            <h3 class="page2-heading">
                                <span x-data="editableField('page2Content.sharePricing.title', '{{ $fund->data['page2Content']['sharePricing']['title'] }}')"
                                      @click="editMode && startEdit()"
                                      :class="editMode ? 'editable' : ''"
                                      x-text="value"></span>
                            </h3>
                            {{-- The reference sets this block's www.foord.com in plain
                                 black; only the MORE ABOUT and sidebar links run gold. --}}
                            <p class="page2-body">
                                <span x-data="editableField('page2Content.sharePricing.text', '{{ addslashes($fund->data['page2Content']['sharePricing']['text']) }}')"
                                      @click="editMode && startEdit()"
                                      :class="editMode ? 'editable' : ''"
                                      x-text="value"></span>
                            </p>
                        </div>
                    @endif

                    <!-- More About the Fund -->
                    @if(isset($fund->data['page2Content']['moreAboutFund']))
                        <div class="page2-section more-about">
                            <h3 class="page2-heading">
                                <span x-data="editableField('page2Content.moreAboutFund.title', '{{ $fund->data['page2Content']['moreAboutFund']['title'] }}')"
                                      @click="editMode && startEdit()"
                                      :class="editMode ? 'editable' : ''"
                                      x-text="value"></span>
                            </h3>
                            @foreach ($fund->data['page2Content']['moreAboutFund']['paragraphs'] as $index => $paragraph)
                                <p class="page2-body" style="margin-bottom: 0;">
                                    <span x-data="editableField('page2Content.moreAboutFund.paragraphs.{{ $index }}', '{{ addslashes($paragraph) }}', 'linkify')"
                                          @click="editMode && ($event.preventDefault(), startEdit())"
                                          :class="editMode ? 'editable' : ''">{!! $linkify($paragraph) !!}</span>
                                </p>
                            @endforeach
                        </div>
                    @endif

                    <!-- Notes (the performance-table footnotes, displayed on
                         page 2 per the 877 reference) -->
                    @if(!empty($fund->data['mainContent']['performanceTable']['footnotes']))
                        <div class="page2-section notes">
                            <h3 class="page2-heading" style="margin-bottom: 2.28mm;">NOTES</h3>
                            <div>
                                @foreach ($fund->data['mainContent']['performanceTable']['footnotes'] as $index => $note)
                                    <p class="page2-note">
                                        <span x-data="editableField('mainContent.performanceTable.footnotes.{{ $index }}', '{!! addslashes($note) !!}', 'noteHang')"
                                              @click="editMode && startEdit()"
                                              :class="editMode ? 'editable' : ''">{!! \App\Support\FactsheetText::noteHang($note) !!}</span>
                                    </p>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Footer -->
                    @if(isset($fund->data['footer']))
                        <div class="footer-divider">
                            <p class="footer-info">
                                <span x-data="editableField('footer.info', '{{ addslashes($fund->data['footer']['info']) }}', 'footerInfo')"
                                      @click="editMode && startEdit()"
                                      :class="editMode ? 'editable' : ''">{!! \App\Support\FactsheetText::footerInfo($fund->data['footer']['info']) !!}</span>
                            </p>
                            <p class="footer-info">
                                <span x-data="editableField('footer.freeOfCharge', '{{ $fund->data['footer']['freeOfCharge'] }}')"
                                      @click="editMode && startEdit()"
                                      :class="editMode ? 'editable' : ''"
                                      x-text="value"></span>
                            </p>
                            <div class="footer-contact">
                                <p>T. <span x-data="editableField('footer.contact.phone', '{{ $fund->data['footer']['contact']['phone'] }}')"
                                           @click="editMode && startEdit()"
                                           :class="editMode ? 'editable' : ''"
                                           x-text="value"></span></p>
                                {{-- The 877 footer carries the phone line only — the
                                     email/website rows print when populated. --}}
                                @if(!empty($fund->data['footer']['contact']['email']))
                                    <p>E. <span x-data="editableField('footer.contact.email', '{{ $fund->data['footer']['contact']['email'] }}')"
                                               @click="editMode && startEdit()"
                                               :class="editMode ? 'editable' : ''"
                                               x-text="value"></span></p>
                                @endif
                                @if(!empty($fund->data['footer']['contact']['website']))
                                    <p><span x-data="editableField('footer.contact.website', '{{ $fund->data['footer']['contact']['website'] }}')"
                                             @click="editMode && startEdit()"
                                             :class="editMode ? 'editable' : ''"
                                             x-text="value"></span></p>
                                @endif
                                {{-- Red Foord acorn leaf — same asset as the signed-off
                                     balanced/flexible templates --}}
                                <img src="{{ asset('images/leaf.png') }}" alt="" class="footer-leaf">
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== JAVASCRIPT ==================== -->
    <script>
        let globalFundEditor = null;
        function fundEditor() {
            return {
                editMode: false,
                notification: { show: false, type: 'success', message: '' },
                init() { globalFundEditor = this; },
                toggleEditMode() { this.editMode = !this.editMode; },
                showNotification(type, message) {
                    this.notification = { show: true, type, message };
                    setTimeout(() => { this.notification.show = false; }, 3000);
                }
            }
        }
        // Display formatters — keep the styled rendering after Alpine
        // re-renders an edited value.
        const editableFormatters = {
            ...window.intlFormatters,
            // The 877 banner drops the class suffix entirely
            fundNameNoClass(value) {
                const m = String(value).match(/^(.+?)\s*[—–-]\s*(CLASS\s+[A-Z][0-9]*)$/i);
                return (m ? m[1] : String(value)).toUpperCase();
            },
            headingSuffix(value) {
                return intlFormatters.supDigits(intlFormatters.supInsideBracket(value)
                    .replace(/\s*\(([^)]+)\)/, ' <span class="title-suffix">($1)</span>'));
            },

            // 877 reference: the TOP 10 sector column prints in title case
            top10Sector(value) {
                return String(value)
                    .replace(/\b\w/g, c => c.toUpperCase())
                    .replace(/Healthcare/, 'Health Care');
            },
            // Reference: URLs and email addresses render naartjie
            linkify(value) {
                return intlFormatters.links(intlFormatters.smartQuotes(value)
                    .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;'));
            }
        };
        function editableField(fieldPath, initialValue, formatter) {
            return {
                fieldPath: fieldPath,
                value: initialValue,
                originalValue: initialValue,
                formatter: formatter || null,
                editing: false,
                saving: false,
                get editMode() { return globalFundEditor?.editMode || false; },
                startEdit() {
                    if (!this.editing && this.editMode) {
                        this.editing = true;
                        this.$nextTick(() => {
                            const span = this.$el;
                            span.innerHTML = `<input type="text" class="edit-input" value="${this.value.replace(/"/g, '&quot;')}" />`;
                            const input = span.querySelector('.edit-input');
                            if (input) {
                                input.focus();
                                input.select();
                                input.addEventListener('keydown', (e) => {
                                    if (e.key === 'Enter') { e.preventDefault(); this.value = input.value; this.saveEdit(); }
                                    else if (e.key === 'Escape') { e.preventDefault(); this.cancelEdit(); }
                                });
                                input.addEventListener('blur', () => { this.value = input.value; this.saveEdit(); });
                            }
                        });
                    }
                },
                async saveEdit() {
                    if (this.saving || this.value === this.originalValue) { this.cancelEdit(); return; }
                    this.saving = true;
                    try {
                        const response = await fetch(`{{ route('funds.update-data', $fund) }}`, {
                            method: 'PATCH',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({ field: this.fieldPath, value: this.value })
                        });
                        const data = await response.json();
                        if (response.ok) {
                            this.originalValue = this.value;
                            this.editing = false;
                            this.updateDisplay();
                            globalFundEditor?.showNotification('success', 'Field updated successfully');
                        } else {
                            this.value = this.originalValue;
                            this.updateDisplay();
                            globalFundEditor?.showNotification('error', data.message || 'Error updating field');
                        }
                    } catch (error) {
                        this.value = this.originalValue;
                        this.updateDisplay();
                        globalFundEditor?.showNotification('error', 'Network error occurred');
                    } finally {
                        this.saving = false;
                        this.editing = false;
                    }
                },
                cancelEdit() {
                    this.value = this.originalValue;
                    this.editing = false;
                    this.updateDisplay();
                },
                updateDisplay() {
                    if (this.editing) return;
                    const fmt = this.formatter && editableFormatters[this.formatter];
                    this.$el.innerHTML = fmt ? fmt(this.value) : this.value;
                },
                init() { this.updateDisplay(); }
            }
        }
    </script>

    @if(isset($fund->data['mainContent']['charts']) || !empty($fund->data['mainContent']['assetAllocation']['geographicEquityExposure']))
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Card 318: every axis label, the "100" and the legend text are
        // black (0x000000 in the 880 reference), not the old #535353 grey.
        const colors = {
            naartjie: '#d25347',
            darkNavy: '#29363d',
            lightBlue: '#7a9cb4'
        };

        const monthNames = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        const formatChartDate = (label) => {
            const m = String(label).match(/^(\d{4})-(\d{2})$/);
            if (!m) return label;
            return monthNames[parseInt(m[2], 10) - 1] + ' ' + m[1].slice(-2);
        };

        @if(!empty($fund->data['mainContent']['assetAllocation']['geographicEquityExposure']))
        // Grouped GEOGRAPHIC EQUITY EXPOSURE column chart (880 reference:
        // Fund red vs MSCI ACWI navy, 0–70% axis with 10% gridless ticks).
        const geoData = @json($fund->data['mainContent']['assetAllocation']['geographicEquityExposure']);
        // Card 214: 4px (1.06mm) ticks hang below the x-axis at each
        // category boundary, both ends included (reference). Drawn here
        // rather than via grid ticks so the axis height (and with it the
        // measured plot box) is unchanged.
        const categoryTicksPlugin = {
            id: 'categoryTicks',
            afterDraw(chart) {
                const { ctx, scales: { x } } = chart;
                const n = chart.data.labels.length;
                if (!n) return;
                const step = (x.right - x.left) / n;
                ctx.save();
                ctx.strokeStyle = '#000';
                ctx.lineWidth = 1;
                ctx.beginPath();
                for (let k = 0; k <= n; k++) {
                    const px = Math.round(x.left + k * step) + 0.5;
                    ctx.moveTo(px, x.top);
                    ctx.lineTo(px, x.top + 4);
                }
                ctx.stroke();
                ctx.restore();
            }
        };
        new Chart(document.getElementById('geoChart').getContext('2d'), {
            type: 'bar',
            plugins: [categoryTicksPlugin],
            data: {
                labels: geoData.map(d => d.name),
                datasets: [
                    {
                        label: 'Fund',
                        data: geoData.map(d => d.fund),
                        backgroundColor: colors.naartjie,
                        categoryPercentage: 0.666,
                        barPercentage: 0.905
                    },
                    {
                        label: 'MSCI ACWI',
                        data: geoData.map(d => d.benchmark),
                        backgroundColor: colors.darkNavy,
                        categoryPercentage: 0.666,
                        barPercentage: 0.905
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: { enabled: true }
                },
                scales: {
                    x: {
                        grid: { display: false, drawTicks: false, tickLength: 0 },
                        // Card 376: axis rules black at the perf chart's 1.2px.
                        border: { color: '#000', width: 1.2 },
                        ticks: {
                            font: { size: 7.2, family: 'Avenir Next, Lato, sans-serif' },
                            color: '#000',
                            maxRotation: 0,
                            autoSkip: false,
                            padding: 3.03
                        }
                    },
                    y: {
                        min: 0,
                        max: 70,
                        grid: { drawOnChartArea: false, drawTicks: true, tickLength: 3, tickColor: '#000' },
                        border: { color: '#000', width: 1.2 },
                        ticks: {
                            font: { size: 7.8, family: 'Avenir Next, Lato, sans-serif' },
                            color: '#000',
                            stepSize: 10,
                            padding: 4,
                            callback: (value) => value + '%'
                        }
                    }
                },
                /* Plot box measured off the 880 reference: x 70.02–128.35mm,
                   0% baseline at y=172.30mm (now 175.19mm, card 376). */
                layout: { padding: { top: 18.34, left: 8, right: 0.5 } }
            }
        });
        @endif

        @if(isset($fund->data['mainContent']['charts']))
        const chartData = @json($fund->data['mainContent']['charts']['performanceData'] ?? []);

        // End value annotation plugin ($ 590 / $ 491 / $ 328 per the
        // 880 reference) — the label sits just right of, and level with,
        // each series' last point.
        const endValuePlugin = {
            id: 'endValueAnnotation',
            afterDraw(chart) {
                const { ctx } = chart;
                chart.data.datasets.forEach((dataset, i) => {
                    const meta = chart.getDatasetMeta(i);
                    if (meta.hidden) return;
                    const lastPoint = meta.data[meta.data.length - 1];
                    if (!lastPoint) return;
                    const lastValue = dataset.data[dataset.data.length - 1];
                    const label = '$ ' + Math.round(lastValue).toLocaleString();
                    ctx.save();
                    // Card 214: Avenir Next Medium 6.75pt (9px), as in the reference.
                    ctx.font = '500 9px Avenir Next, Lato, sans-serif';
                    ctx.fillStyle = dataset.borderColor;
                    ctx.textAlign = 'left';
                    ctx.textBaseline = 'middle';
                    ctx.fillText(label, lastPoint.x + 8.6, lastPoint.y - 1.5);
                    ctx.restore();
                });
            }
        };

        // The reference draws no axis box: the only horizontal rule is the
        // 100 baseline (which every series dips below), and the vertical
        // rule stops where it meets that baseline. Both are drawn here, with
        // the "100" label set above the line as the reference places it.
        const baselinePlugin = {
            id: 'hundredBaseline',
            afterDraw(chart) {
                const { ctx, chartArea, scales } = chart;
                const yHundred = scales.y.getPixelForValue(100);
                ctx.save();
                ctx.strokeStyle = '#000';
                ctx.lineWidth = 1.2;
                ctx.beginPath();
                ctx.moveTo(chartArea.left, yHundred);
                ctx.lineTo(chartArea.right, yHundred);
                ctx.moveTo(chartArea.left, chartArea.top);
                ctx.lineTo(chartArea.left, chartArea.bottom);
                ctx.stroke();
                // Card 214: a 3px (0.78mm) tick hangs below the baseline at
                // each labelled date, the first one on the y-axis.
                ctx.lineWidth = 1;
                ctx.beginPath();
                scales.x.ticks.forEach((tick, i) => {
                    if (!tick.label) return;
                    const x = Math.round(scales.x.getPixelForTick(i)) + 0.5;
                    ctx.moveTo(x, yHundred);
                    ctx.lineTo(x, yHundred + 3);
                });
                ctx.stroke();
                ctx.font = '7.9px Avenir Next, Lato, sans-serif';
                ctx.fillStyle = '#000';
                ctx.textAlign = 'right';
                ctx.textBaseline = 'middle';
                ctx.fillText('100', chartArea.left - 2.5, yHundred - 5);
                ctx.restore();
            }
        };

        // Three series (880 reference): Fund red, the MSCI benchmark dark
        // navy, the Morningstar peer group steel blue. The end-value plugin
        // attaches to this chart only (a global register would annotate the
        // geographic bar chart too).
        // Scale bounds per the reference: the plot clears the highest series
        // by 4 index points and drops 6.6 below the lowest, which puts the
        // 100 baseline ~2/3 of the way down the plot.
        const perfValues = chartData.flatMap(d => [d.fund, d.benchmark, d.peerGroup]).filter(v => typeof v === 'number');
        const perfMax = Math.max(...perfValues) + 4.3;
        const perfMin = Math.min(...perfValues) - 4.0;

        new Chart(document.getElementById('performanceChart').getContext('2d'), {
            type: 'line',
            plugins: [endValuePlugin, baselinePlugin],
            data: {
                labels: chartData.map(d => d.date),
                datasets: [
                    {
                        label: 'Fund',
                        data: chartData.map(d => d.fund),
                        borderColor: colors.naartjie,
                        borderWidth: 1.5,
                        pointRadius: 0,
                        tension: 0.3,
                        fill: false
                    },
                    {
                        label: 'MSC AC World Index',
                        data: chartData.map(d => d.benchmark),
                        borderColor: colors.darkNavy,
                        borderWidth: 1.5,
                        pointRadius: 0,
                        tension: 0.3,
                        fill: false
                    },
                    {
                        label: 'Peer Group',
                        data: chartData.map(d => d.peerGroup),
                        borderColor: colors.lightBlue,
                        borderWidth: 1.5,
                        pointRadius: 0,
                        tension: 0.3,
                        fill: false
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: { enabled: true }
                },
                scales: {
                    x: {
                        display: true,
                        grid: { display: false, drawTicks: false, tickLength: 0 },
                        border: { display: false },
                        ticks: {
                            font: { size: 7.9, family: 'Avenir Next, Lato, sans-serif' },
                            color: '#000',
                            maxRotation: 0,
                            autoSkip: false,
                            padding: 6.84,
                            // Reference ticks: Apr 13, Apr 15, … — every 24
                            // months from the first point (the series opens at
                            // Apr 2013, index 0).
                            callback: function (value, index) {
                                return index % 24 === 0 ? formatChartDate(this.getLabelForValue(value)) : null;
                            }
                        }
                    },
                    y: {
                        display: true,
                        // Linear scale (the 877 sheet is logarithmic; this one
                        // is not — its 100 baseline sits at a fixed distance
                        // per index point). Gridlines, ticks and the axis
                        // border are all drawn by baselinePlugin instead.
                        grid: { display: false },
                        border: { display: false },
                        ticks: { display: false },
                        min: perfMin,
                        max: perfMax
                    }
                },
                /* Plot box measured off the 880 reference: x 140.97–193.21mm,
                   100 baseline at y=175.43mm. */
                layout: {
                    padding: { right: 40.39, top: 10.96, left: 18.54 }
                }
            }
        });
        @endif
    </script>
    @endif
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Cetak Laporan') — {{ $profile->name ?? 'Logos Coffee' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: #f1f5f9;
            color: #1e293b;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        /* ===== SCREEN LAYOUT ===== */
        .print-toolbar {
            position: sticky; top: 0; z-index: 100;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            padding: 16px 24px;
            display: flex; align-items: center; justify-content: space-between;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        }
        .print-toolbar h1 {
            color: white; font-size: 14px; font-weight: 800; letter-spacing: -0.02em;
        }
        .print-toolbar .actions { display: flex; gap: 8px; align-items: center; }
        .btn-print {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 10px 20px; border-radius: 12px; font-size: 13px; font-weight: 700;
            border: none; cursor: pointer; transition: all 0.2s;
        }
        .btn-print.primary {
            background: white; color: #0f172a;
            box-shadow: 0 2px 8px rgba(255,255,255,0.15);
        }
        .btn-print.primary:hover { background: #f8fafc; transform: translateY(-1px); }
        .btn-print.secondary {
            background: rgba(255,255,255,0.1); color: rgba(255,255,255,0.8);
            border: 1px solid rgba(255,255,255,0.15);
        }
        .btn-print.secondary:hover { background: rgba(255,255,255,0.15); color: white; }

        .print-container {
            max-width: 900px; margin: 32px auto; padding: 0 16px;
        }
        .print-page {
            background: white; border-radius: 24px; padding: 48px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.06);
            border: 1px solid #e2e8f0;
        }

        /* ===== COMMON REPORT STYLES ===== */
        .report-header {
            border-bottom: 2px solid #0f172a; padding-bottom: 20px; margin-bottom: 28px;
            display: flex; justify-content: space-between; align-items: flex-start;
        }
        .report-header .brand h2 {
            font-size: 22px; font-weight: 900; color: #0f172a; letter-spacing: -0.04em;
        }
        .report-header .brand p {
            font-size: 11px; font-weight: 600; color: #94a3b8;
            text-transform: uppercase; letter-spacing: 0.12em; margin-top: 2px;
        }
        .report-header .meta { text-align: right; }
        .report-header .meta .title {
            font-size: 16px; font-weight: 900; color: #0f172a;
            letter-spacing: -0.03em; margin-bottom: 4px;
        }
        .report-header .meta p {
            font-size: 11px; color: #64748b; font-weight: 500;
        }

        .summary-grid {
            display: grid; gap: 12px; margin-bottom: 28px;
        }
        .summary-grid.cols-3 { grid-template-columns: repeat(3, 1fr); }
        .summary-grid.cols-4 { grid-template-columns: repeat(4, 1fr); }
        .summary-grid.cols-2 { grid-template-columns: repeat(2, 1fr); }
        .summary-card {
            background: #f8fafc; border: 1px solid #e2e8f0;
            border-radius: 16px; padding: 16px;
        }
        .summary-card .label {
            font-size: 9px; font-weight: 800; color: #94a3b8;
            text-transform: uppercase; letter-spacing: 0.15em; margin-bottom: 6px;
        }
        .summary-card .value {
            font-size: 18px; font-weight: 900; color: #0f172a;
            letter-spacing: -0.03em;
        }
        .summary-card .value.positive { color: #059669; }
        .summary-card .value.negative { color: #dc2626; }
        .summary-card .value.warning { color: #d97706; }
        .summary-card .sub {
            font-size: 10px; color: #94a3b8; font-weight: 600; margin-top: 4px;
        }

        .highlight-card {
            background: #0f172a; border-radius: 20px; padding: 24px;
            color: white; margin-bottom: 28px;
            display: flex; justify-content: space-between; align-items: center;
        }
        .highlight-card .label {
            font-size: 10px; font-weight: 700; color: #94a3b8;
            text-transform: uppercase; letter-spacing: 0.15em; margin-bottom: 4px;
        }
        .highlight-card .value {
            font-size: 28px; font-weight: 900; letter-spacing: -0.04em;
        }
        .highlight-card .right { text-align: right; }
        .highlight-card .right p { font-size: 12px; color: #94a3b8; font-weight: 500; }

        .section-title {
            font-size: 13px; font-weight: 900; color: #0f172a;
            text-transform: uppercase; letter-spacing: 0.08em;
            margin-bottom: 12px; padding-bottom: 8px;
            border-bottom: 1px solid #e2e8f0;
        }

        table.report-table {
            width: 100%; border-collapse: collapse; font-size: 12px;
        }
        table.report-table thead th {
            background: #f8fafc; padding: 10px 12px; text-align: left;
            font-size: 9px; font-weight: 800; color: #94a3b8;
            text-transform: uppercase; letter-spacing: 0.15em;
            border-bottom: 2px solid #e2e8f0;
        }
        table.report-table thead th.right { text-align: right; }
        table.report-table tbody td {
            padding: 10px 12px; border-bottom: 1px solid #f1f5f9;
            font-weight: 500; color: #334155;
        }
        table.report-table tbody td.right { text-align: right; }
        table.report-table tbody td.bold { font-weight: 700; color: #0f172a; }
        table.report-table tbody td.mono {
            font-family: 'Courier New', monospace; font-weight: 600;
        }
        table.report-table tbody tr:hover { background: #fafbfc; }
        table.report-table tfoot td {
            padding: 12px; font-weight: 800; color: #0f172a;
            border-top: 2px solid #0f172a; font-size: 13px;
        }
        table.report-table tfoot td.right { text-align: right; }

        .badge {
            display: inline-block; padding: 3px 10px; border-radius: 8px;
            font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em;
        }
        .badge.blue { background: #eff6ff; color: #2563eb; }
        .badge.green { background: #f0fdf4; color: #16a34a; }
        .badge.amber { background: #fffbeb; color: #d97706; }
        .badge.slate { background: #f1f5f9; color: #475569; }

        .report-footer {
            margin-top: 32px; padding-top: 16px;
            border-top: 1px solid #e2e8f0;
            display: flex; justify-content: space-between;
            font-size: 10px; color: #94a3b8; font-weight: 500;
        }

        .filter-bar {
            background: #fffbeb; border: 1px solid #fde68a;
            border-radius: 12px; padding: 12px 16px; margin-bottom: 20px;
            display: flex; align-items: center; gap: 8px;
            font-size: 11px; font-weight: 600; color: #92400e;
        }
        .filter-bar svg { width: 16px; height: 16px; flex-shrink: 0; }

        .empty-state {
            text-align: center; padding: 48px 0; color: #94a3b8;
        }
        .empty-state p { font-size: 13px; font-weight: 600; }

        /* ===== PRINT STYLES ===== */
        @media print {
            body { background: white; }
            .print-toolbar { display: none !important; }
            .print-container { max-width: 100%; margin: 0; padding: 0; }
            .print-page {
                border-radius: 0; box-shadow: none; border: none;
                padding: 24px;
            }
            .summary-card { break-inside: avoid; }
            table.report-table { page-break-inside: auto; }
            table.report-table tbody tr { break-inside: avoid; }
            .highlight-card { break-inside: avoid; }
        }

        @page {
            size: A4; margin: 12mm 10mm;
        }
    </style>
</head>
<body>
    <!-- Toolbar (hidden on print) -->
    <div class="print-toolbar">
        <h1>@yield('toolbar-title', 'Cetak Laporan')</h1>
        <div class="actions">
            <a href="{{ url()->previous() }}" class="btn-print secondary">
                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali
            </a>
            @hasSection('export-url')
            <a href="@yield('export-url')" class="btn-print secondary" style="background: #16a34a; color: white; border: none; hover: background-color: #15803d;">
                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="stroke-width: 2.5px;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Unduh Excel
            </a>
            @endif
            <button onclick="window.print()" class="btn-print primary">
                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Cetak / PDF
            </button>
        </div>
    </div>

    <!-- Print Content -->
    <div class="print-container">
        <div class="print-page">
            @yield('content')
        </div>
    </div>
</body>
</html>

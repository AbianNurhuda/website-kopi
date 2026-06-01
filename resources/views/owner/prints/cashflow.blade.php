@extends('layouts.print')
@section('title', 'Cetak Laporan Arus Kas')
@section('toolbar-title', '📋 Cetak Pemasukan & Pengeluaran')
@section('export-url', route('owner.financial.cashflow.export', ['start_date' => $startDate, 'end_date' => $endDate]))

@section('content')
    {{-- Header --}}
    <div class="report-header">
        <div class="brand">
            <h2>{{ $profile->name ?? 'Logos Coffee' }}</h2>
            <p>{{ $profile->address ?? 'Laporan Keuangan' }}</p>
        </div>
        <div class="meta">
            <div class="title">Laporan Arus Kas</div>
            <p>Dicetak: {{ now()->format('d M Y, H:i') }}</p>
            @if($startDate || $endDate)
            <p>Periode: {{ $startDate ? \Carbon\Carbon::parse($startDate)->format('d M Y') : 'Awal' }} — {{ $endDate ? \Carbon\Carbon::parse($endDate)->format('d M Y') : 'Hari Ini' }}</p>
            @else
            <p>Periode: Semua Data</p>
            @endif
        </div>
    </div>

    {{-- Filter indicator --}}
    @if($startDate || $endDate)
    <div class="filter-bar">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
        Filter aktif: {{ $startDate ? \Carbon\Carbon::parse($startDate)->format('d M Y') : '-' }} s/d {{ $endDate ? \Carbon\Carbon::parse($endDate)->format('d M Y') : '-' }}
    </div>
    @endif

    {{-- Main Highlight: Net Cashflow --}}
    <div class="highlight-card" style="background: {{ $netCashflow >= 0 ? '#064e3b' : '#7f1d1d' }};">
        <div>
            <div class="label">Arus Kas Bersih (Net Cashflow)</div>
            <div class="value">Rp {{ number_format($netCashflow, 0, ',', '.') }}</div>
        </div>
        <div class="right">
            <p>{{ $netCashflow >= 0 ? '✅ Surplus (Kas Positif)' : '⚠️ Defisit (Kas Negatif)' }}</p>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="summary-grid cols-4">
        <div class="summary-card">
            <div class="label">Total Pemasukan</div>
            <div class="value positive">Rp {{ number_format($totalIncome, 0, ',', '.') }}</div>
            <div class="sub">{{ $totalOrders }} pesanan selesai</div>
        </div>
        <div class="summary-card">
            <div class="label">Total Pengeluaran</div>
            <div class="value negative">Rp {{ number_format($totalExpenses, 0, ',', '.') }}</div>
            <div class="sub">{{ $expenses->count() }} transaksi</div>
        </div>
        <div class="summary-card">
            <div class="label">Subtotal Penjualan</div>
            <div class="value">Rp {{ number_format($totalSubtotal, 0, ',', '.') }}</div>
            <div class="sub">Sebelum pajak</div>
        </div>
        <div class="summary-card">
            <div class="label">Pajak PB1 (10%)</div>
            <div class="value warning">Rp {{ number_format($totalTax, 0, ',', '.') }}</div>
            <div class="sub">Titipan pajak</div>
        </div>
    </div>

    {{-- ====== SECTION: PEMASUKAN ====== --}}
    <div class="section-title" style="margin-top: 8px;">📈 Rincian Pemasukan ({{ $totalOrders }} Pesanan Selesai)</div>

    @if($orders->isEmpty())
    <div class="empty-state" style="padding: 24px 0;">
        <p>Tidak ada data pemasukan pada periode ini.</p>
    </div>
    @else
    <table class="report-table" style="margin-bottom: 28px;">
        <thead>
            <tr>
                <th style="width: 36px;">No</th>
                <th>Tanggal</th>
                <th>Customer</th>
                <th>Meja</th>
                <th class="right">Subtotal</th>
                <th class="right">Pajak</th>
                <th class="right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $i => $order)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td class="bold">{{ $order->created_at->format('d M Y, H:i') }}</td>
                <td>{{ $order->customer_name ?: 'Tanpa Nama' }}</td>
                <td><span class="badge blue">{{ $order->table_number }}</span></td>
                <td class="right">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
                <td class="right" style="color: #d97706;">Rp {{ number_format($order->tax_amount, 0, ',', '.') }}</td>
                <td class="right bold" style="color: #059669;">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" style="color: #059669;">Total Pemasukan</td>
                <td class="right">Rp {{ number_format($totalSubtotal, 0, ',', '.') }}</td>
                <td class="right" style="color: #d97706;">Rp {{ number_format($totalTax, 0, ',', '.') }}</td>
                <td class="right" style="color: #059669;">Rp {{ number_format($totalIncome, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
    @endif

    {{-- ====== SECTION: PENGELUARAN ====== --}}
    <div class="section-title">📉 Rincian Pengeluaran ({{ $expenses->count() }} Transaksi)</div>

    {{-- Expense by Category mini-table --}}
    @if($expenseByCategory->count() > 0)
    <table class="report-table" style="margin-bottom: 16px;">
        <thead>
            <tr>
                <th>Kategori</th>
                <th class="right">Jumlah</th>
                <th class="right">Nominal</th>
                <th class="right">Porsi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($expenseByCategory->sortByDesc('total') as $cat)
            <tr>
                <td class="bold">{{ $cat['category'] }}</td>
                <td class="right">{{ $cat['count'] }}</td>
                <td class="right bold" style="color: #dc2626;">Rp {{ number_format($cat['total'], 0, ',', '.') }}</td>
                <td class="right">{{ $totalExpenses > 0 ? number_format(($cat['total'] / $totalExpenses) * 100, 1) : 0 }}%</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    @if($expenses->isEmpty())
    <div class="empty-state" style="padding: 24px 0;">
        <p>Tidak ada data pengeluaran pada periode ini.</p>
    </div>
    @else
    <table class="report-table" style="margin-bottom: 28px;">
        <thead>
            <tr>
                <th style="width: 36px;">No</th>
                <th>Tanggal</th>
                <th>Kategori</th>
                <th>Catatan</th>
                <th class="right">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($expenses as $i => $expense)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td class="bold">{{ \Carbon\Carbon::parse($expense->expense_date)->format('d M Y') }}</td>
                <td><span class="badge slate">{{ $expense->category }}</span></td>
                <td>{{ $expense->note ?: '-' }}</td>
                <td class="right bold" style="color: #dc2626;">Rp {{ number_format($expense->amount, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" style="color: #dc2626;">Total Pengeluaran</td>
                <td class="right" style="color: #dc2626;">Rp {{ number_format($totalExpenses, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
    @endif

    {{-- ====== FINAL SUMMARY ====== --}}
    <div class="highlight-card" style="background: {{ $netCashflow >= 0 ? '#0f172a' : '#450a0a' }};">
        <div style="width: 100%;">
            <table style="width: 100%; color: white; font-size: 14px; border-collapse: collapse;">
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.1);">
                    <td style="padding: 8px 0; font-weight: 600; color: #94a3b8;">Total Pemasukan</td>
                    <td style="padding: 8px 0; text-align: right; font-weight: 800; color: #34d399;">+ Rp {{ number_format($totalIncome, 0, ',', '.') }}</td>
                </tr>
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.1);">
                    <td style="padding: 8px 0; font-weight: 600; color: #94a3b8;">Total Pengeluaran</td>
                    <td style="padding: 8px 0; text-align: right; font-weight: 800; color: #f87171;">- Rp {{ number_format($totalExpenses, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td style="padding: 12px 0 4px; font-weight: 900; font-size: 16px;">ARUS KAS BERSIH</td>
                    <td style="padding: 12px 0 4px; text-align: right; font-weight: 900; font-size: 22px; letter-spacing: -0.04em; color: {{ $netCashflow >= 0 ? '#34d399' : '#f87171' }};">
                        Rp {{ number_format($netCashflow, 0, ',', '.') }}
                    </td>
                </tr>
            </table>
        </div>
    </div>

    {{-- Footer --}}
    <div class="report-footer">
        <span>{{ $profile->name ?? 'Logos Coffee' }} — Laporan Arus Kas (Pemasukan & Pengeluaran)</span>
        <span>Halaman 1 • Dicetak {{ now()->format('d/m/Y H:i') }}</span>
    </div>
@endsection

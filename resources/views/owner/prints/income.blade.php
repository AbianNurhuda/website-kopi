@extends('layouts.print')
@section('title', 'Cetak Laporan Pemasukan')
@section('toolbar-title', '📋 Cetak Data Pemasukan')
@section('export-url', route('owner.financial.income.export', ['start_date' => $startDate, 'end_date' => $endDate]))

@section('content')
    {{-- Header --}}
    <div class="report-header">
        <div class="brand">
            <h2>{{ $profile->name ?? 'Logos Coffee' }}</h2>
            <p>{{ $profile->address ?? 'Laporan Keuangan' }}</p>
        </div>
        <div class="meta">
            <div class="title">Laporan Pemasukan</div>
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

    {{-- Summary Cards --}}
    <div class="summary-grid cols-4">
        <div class="summary-card">
            <div class="label">Total Pemasukan (Gross)</div>
            <div class="value positive">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
            <div class="sub">Termasuk pajak</div>
        </div>
        <div class="summary-card">
            <div class="label">Subtotal (Sebelum Pajak)</div>
            <div class="value">Rp {{ number_format($totalSubtotal, 0, ',', '.') }}</div>
        </div>
        <div class="summary-card">
            <div class="label">Pajak PB1 (10%)</div>
            <div class="value warning">Rp {{ number_format($totalTax, 0, ',', '.') }}</div>
            <div class="sub">Titipan pajak</div>
        </div>
        <div class="summary-card">
            <div class="label">Total Pesanan</div>
            <div class="value">{{ $totalOrders }}</div>
            <div class="sub">Pesanan selesai</div>
        </div>
    </div>

    {{-- Highlight --}}
    <div class="highlight-card">
        <div>
            <div class="label">Total Pemasukan Bersih</div>
            <div class="value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
        </div>
        <div class="right">
            <p>Rata-rata: Rp {{ number_format($totalOrders > 0 ? $totalRevenue / $totalOrders : 0, 0, ',', '.') }} / pesanan</p>
        </div>
    </div>

    {{-- Payment Method Breakdown --}}
    @if($byPayment->count() > 0)
    <div class="section-title">Rincian Per Metode Pembayaran</div>
    <table class="report-table" style="margin-bottom: 28px;">
        <thead>
            <tr>
                <th>Metode Pembayaran</th>
                <th class="right">Jumlah Transaksi</th>
                <th class="right">Total Nominal</th>
                <th class="right">Porsi (%)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($byPayment->sortByDesc('total') as $pm)
            <tr>
                <td class="bold">{{ ucfirst($pm['method']) }}</td>
                <td class="right">{{ $pm['count'] }} pesanan</td>
                <td class="right bold">Rp {{ number_format($pm['total'], 0, ',', '.') }}</td>
                <td class="right">{{ $totalRevenue > 0 ? number_format(($pm['total'] / $totalRevenue) * 100, 1) : 0 }}%</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    {{-- Detail Table --}}
    <div class="section-title">Detail Seluruh Pemasukan (Pesanan Selesai)</div>
    @if($orders->isEmpty())
    <div class="empty-state">
        <p>Tidak ada data pemasukan pada periode ini.</p>
    </div>
    @else
    <table class="report-table">
        <thead>
            <tr>
                <th style="width: 36px;">No</th>
                <th>Tanggal & Waktu</th>
                <th>Customer</th>
                <th>Meja</th>
                <th>Metode</th>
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
                <td><span class="badge green">{{ ucfirst($order->payment_method ?? '-') }}</span></td>
                <td class="right">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
                <td class="right" style="color: #d97706;">Rp {{ number_format($order->tax_amount, 0, ',', '.') }}</td>
                <td class="right bold" style="color: #059669;">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5">Total Pemasukan</td>
                <td class="right">Rp {{ number_format($totalSubtotal, 0, ',', '.') }}</td>
                <td class="right" style="color: #d97706;">Rp {{ number_format($totalTax, 0, ',', '.') }}</td>
                <td class="right" style="color: #059669;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
    @endif

    {{-- Footer --}}
    <div class="report-footer">
        <span>{{ $profile->name ?? 'Logos Coffee' }} — Laporan Pemasukan</span>
        <span>Halaman 1 • Dicetak {{ now()->format('d/m/Y H:i') }}</span>
    </div>
@endsection

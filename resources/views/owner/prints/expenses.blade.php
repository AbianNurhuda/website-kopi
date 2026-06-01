@extends('layouts.print')
@section('title', 'Cetak Laporan Pengeluaran')
@section('toolbar-title', '📋 Cetak Data Pengeluaran')
@section('export-url', route('owner.financial.expenses.export', ['start_date' => $startDate, 'end_date' => $endDate]))

@section('content')
    {{-- Header --}}
    <div class="report-header">
        <div class="brand">
            <h2>{{ $profile->name ?? 'Logos Coffee' }}</h2>
            <p>{{ $profile->address ?? 'Laporan Keuangan' }}</p>
        </div>
        <div class="meta">
            <div class="title">Laporan Pengeluaran</div>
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
    <div class="summary-grid cols-3">
        <div class="summary-card">
            <div class="label">Total Pengeluaran</div>
            <div class="value negative">Rp {{ number_format($totalExpenses, 0, ',', '.') }}</div>
            <div class="sub">{{ $expenses->count() }} transaksi</div>
        </div>
        <div class="summary-card">
            <div class="label">Rata-Rata per Transaksi</div>
            <div class="value">Rp {{ number_format($expenses->count() > 0 ? $totalExpenses / $expenses->count() : 0, 0, ',', '.') }}</div>
        </div>
        <div class="summary-card">
            <div class="label">Kategori Terbanyak</div>
            @php $topCat = $byCategory->sortByDesc('total')->first(); @endphp
            <div class="value" style="font-size: 15px;">{{ $topCat['category'] ?? '-' }}</div>
            <div class="sub">{{ $topCat ? 'Rp ' . number_format($topCat['total'], 0, ',', '.') : '' }}</div>
        </div>
    </div>

    {{-- Category Breakdown --}}
    @if($byCategory->count() > 0)
    <div class="section-title">Rincian Per Kategori</div>
    <table class="report-table" style="margin-bottom: 28px;">
        <thead>
            <tr>
                <th>Kategori</th>
                <th class="right">Jumlah Transaksi</th>
                <th class="right">Total Nominal</th>
                <th class="right">Porsi (%)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($byCategory->sortByDesc('total') as $cat)
            <tr>
                <td class="bold">{{ $cat['category'] }}</td>
                <td class="right">{{ $cat['count'] }} transaksi</td>
                <td class="right bold">Rp {{ number_format($cat['total'], 0, ',', '.') }}</td>
                <td class="right">{{ $totalExpenses > 0 ? number_format(($cat['total'] / $totalExpenses) * 100, 1) : 0 }}%</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    {{-- Detail Table --}}
    <div class="section-title">Detail Seluruh Pengeluaran</div>
    @if($expenses->isEmpty())
    <div class="empty-state">
        <p>Tidak ada data pengeluaran pada periode ini.</p>
    </div>
    @else
    <table class="report-table">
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
                <td colspan="4">Total Pengeluaran</td>
                <td class="right" style="color: #dc2626;">Rp {{ number_format($totalExpenses, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
    @endif

    {{-- Footer --}}
    <div class="report-footer">
        <span>{{ $profile->name ?? 'Logos Coffee' }} — Laporan Pengeluaran</span>
        <span>Halaman 1 • Dicetak {{ now()->format('d/m/Y H:i') }}</span>
    </div>
@endsection

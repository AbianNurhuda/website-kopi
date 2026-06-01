@extends('layouts.owner')
@section('title', 'Rekap Pembelian Barang')

@section('content')
<div class="space-y-8">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start gap-4">
        <div>
            <h3 class="text-3xl font-black text-gray-900 tracking-tighter">Rekap Data Pembelian</h3>
            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">Laporan Belanja Pengadaan Barang & Bahan Baku Lunas</p>
        </div>
        <div class="flex gap-2">
            <button onclick="window.print()" class="flex items-center gap-1.5 px-4 py-2.5 border border-gray-200 text-gray-700 text-xs font-bold rounded-xl hover:bg-gray-50 transition-all no-print">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Cetak Laporan
            </button>
            {{-- Tombol Buat PO hanya tersedia di Dashboard Admin --}}
        </div>
    </div>

    {{-- Filter Card (no-print) --}}
    <div class="bg-white border border-gray-200 rounded-[2rem] shadow-sm p-6 sm:p-8 no-print">
        <h4 class="font-black text-gray-900 text-sm mb-4 uppercase tracking-widest text-gray-400">Filter Pencarian Laporan</h4>
        
        <form action="{{ route('owner.purchase-recap.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Mitra Supplier</label>
                <select name="supplier_id" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:bg-white focus:ring-2 focus:ring-black/5 focus:border-black transition-all">
                    <option value="">-- Semua Supplier --</option>
                    @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" {{ $supplierId == $supplier->id ? 'selected' : '' }}>{{ $supplier->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Dari Tanggal Belanja</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:bg-white focus:ring-2 focus:ring-black/5 focus:border-black transition-all">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Sampai Tanggal Belanja</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold focus:bg-white focus:ring-2 focus:ring-black/5 focus:border-black transition-all">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 py-3 bg-black text-white text-xs font-black rounded-xl hover:bg-gray-800 transition-colors text-center">
                    Terapkan Filter
                </button>
                @if($supplierId || $startDate || $endDate)
                <a href="{{ route('owner.purchase-recap.index') }}" class="px-4 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl transition-colors text-center flex items-center justify-center">
                    Reset
                </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Stats Cards Row --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-[2rem] border border-gray-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-0.5">Total Belanja Lunas</p>
                <p class="text-2xl font-black text-gray-900 tracking-tighter">Rp {{ number_format($totalSpending, 0, ',', '.') }}</p>
            </div>
        </div>
        <div class="bg-white p-6 rounded-[2rem] border border-gray-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-0.5">Volume Pengadaan (Lunas)</p>
                <p class="text-2xl font-black text-gray-900 tracking-tighter">{{ $totalPurchasesCount }} Transaksi PO</p>
            </div>
        </div>
        <div class="bg-white p-6 rounded-[2rem] border border-gray-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-0.5">Rata-Rata Belanja per PO</p>
                <p class="text-2xl font-black text-gray-900 tracking-tighter">Rp {{ number_format($totalSpending / max(1, $totalPurchasesCount), 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    {{-- Analytical Breakdowns (Suppliers & Top items) --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        {{-- Supplier Spending Breakdown --}}
        <div class="bg-white border border-gray-200 rounded-[2rem] shadow-sm p-6 sm:p-8">
            <h4 class="font-black text-gray-900 text-base mb-1">Pengeluaran per Supplier</h4>
            <p class="text-xs text-gray-400 mb-6">Porsi alokasi dana belanja dan jumlah PO lunas per mitra supplier</p>

            @if($supplierSpending->isEmpty())
            <p class="text-xs text-gray-400 italic text-center py-6">Belum ada pengeluaran belanja lunas ke supplier.</p>
            @else
            <div class="space-y-5">
                @foreach($supplierSpending as $spend)
                @php
                    $percentage = $totalSpending > 0 ? ($spend->total_spend / $totalSpending) * 100 : 0;
                @endphp
                <div class="space-y-1.5">
                    <div class="flex justify-between items-center text-xs">
                        <strong class="text-gray-800">{{ $spend->supplier->name ?? 'Supplier Terhapus' }}</strong>
                        <div class="text-right">
                            <span class="font-extrabold text-gray-900">Rp {{ number_format($spend->total_spend, 0, ',', '.') }}</span>
                            <span class="text-gray-400 text-[10px] ml-1">({{ $spend->order_count }} PO)</span>
                        </div>
                    </div>
                    <div class="w-full h-2.5 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full bg-slate-900 rounded-full transition-all" style="width: {{ $percentage }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>

        {{-- Top Raw Materials Purchased --}}
        <div class="bg-white border border-gray-200 rounded-[2rem] shadow-sm p-6 sm:p-8">
            <h4 class="font-black text-gray-900 text-base mb-1">Top 5 Bahan Baku Paling Banyak Dibeli</h4>
            <p class="text-xs text-gray-400 mb-6">Logistik bahan baku/barang dengan akumulasi pengeluaran tertinggi</p>

            @if($topItems->isEmpty())
            <p class="text-xs text-gray-400 italic text-center py-6">Belum ada rincian logistik barang yang diterima lunas.</p>
            @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-gray-100 text-[10px] font-black text-gray-400 uppercase tracking-wider pb-2">
                            <th class="pb-2">Nama Bahan / Barang</th>
                            <th class="pb-2 text-right">Volume</th>
                            <th class="pb-2 text-center">Satuan</th>
                            <th class="pb-2 text-right">Total Anggaran</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($topItems as $item)
                        <tr>
                            <td class="py-3 font-bold text-gray-900">{{ $item->item_name }}</td>
                            <td class="py-3 font-semibold text-gray-700 text-right">{{ $item->total_qty }}</td>
                            <td class="py-3 font-semibold text-gray-400 text-center">{{ $item->unit }}</td>
                            <td class="py-3 font-extrabold text-slate-900 text-right">Rp {{ number_format($item->total_spend, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>

    </div>

    {{-- Main Purchase Recaps Table --}}
    <div class="bg-white border border-gray-200 rounded-[2rem] shadow-sm overflow-hidden">
        <div class="p-6 sm:p-8 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-gray-50/50">
            <div>
                <h4 class="font-black text-gray-900 text-lg">Log Jurnal Belanja Lunas</h4>
                <p class="text-xs text-gray-400 mt-0.5">Daftar transaksi pengadaan barang masuk berstatus lunas & diterima</p>
            </div>
        </div>

        @if($purchases->isEmpty())
        <div class="p-12 text-center">
            <div class="w-16 h-16 bg-gray-50 text-gray-400 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h5 class="font-bold text-gray-700">Tidak Ada Data Belanja</h5>
            <p class="text-sm text-gray-400 mt-1 max-w-sm mx-auto">Tidak ditemukan Purchase Order berstatus "received" (Diterima) pada rentang filter ini.</p>
        </div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-100 text-[10px] font-black text-gray-400 uppercase tracking-widest bg-gray-50/50">
                        <th class="py-4.5 px-6 sm:px-8">No. PO</th>
                        <th class="py-4.5 px-6">Tanggal Belanja</th>
                        <th class="py-4.5 px-6">Pemasok (Supplier)</th>
                        <th class="py-4.5 px-6 text-right">Nominal Pengeluaran</th>
                        <th class="py-4.5 px-6 sm:px-8 text-right no-print">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($purchases as $purchase)
                    <tr class="hover:bg-gray-50/60 transition-colors group">
                        <td class="py-5 px-6 sm:px-8">
                            <div class="font-bold text-gray-900">{{ $purchase->po_number }}</div>
                            <div class="text-[10px] text-gray-400 font-bold uppercase tracking-wider mt-0.5">Lunas Diterima</div>
                        </td>
                        <td class="py-5 px-6 text-sm font-semibold text-gray-700">
                            {{ $purchase->purchase_date ? \Carbon\Carbon::parse($purchase->purchase_date)->format('d M Y') : $purchase->updated_at->format('d M Y') }}
                        </td>
                        <td class="py-5 px-6">
                            @if($purchase->supplier)
                            <div class="font-bold text-gray-800 text-sm">{{ $purchase->supplier->name }}</div>
                            <div class="text-xs text-gray-400 mt-0.5">PIC: {{ $purchase->supplier->contact_person ?? '-' }}</div>
                            @else
                            <span class="text-gray-400 font-medium text-sm">- Supplier Terhapus -</span>
                            @endif
                        </td>
                        <td class="py-5 px-6 text-right">
                            <span class="text-sm font-extrabold text-slate-900">Rp {{ number_format($purchase->total_amount, 0, ',', '.') }}</span>
                        </td>
                        <td class="py-5 px-6 sm:px-8 text-right no-print">
                            <a href="{{ route('owner.purchase-orders.show', $purchase->id) }}" class="inline-flex items-center gap-1 px-3 py-1.5 border border-gray-200 text-gray-700 hover:text-black hover:bg-gray-100 rounded-xl text-xs font-bold transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                Detail PO
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>

</div>

{{-- Standard print styles mapping --}}
<style>
    @media print {
        aside, header, .no-print, nav, button, a {
            display: none !important;
        }
        body {
            background-color: white !important;
            color: black !important;
            font-size: 12px !important;
            overflow: visible !important;
            height: auto !important;
        }
        main {
            overflow: visible !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        .max-w-\[1200px\] {
            max-w: 100% !important;
            padding: 0 !important;
        }
        .grid {
            display: grid !important;
            grid-template-cols: 1fr 1fr !important;
            gap: 1.5rem !important;
        }
        .rounded-\[2rem\] {
            border-radius: 0.5rem !important;
        }
    }
</style>
@endsection

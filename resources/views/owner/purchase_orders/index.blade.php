@extends('layouts.owner')
@section('title', 'Persetujuan Pengadaan & PO')

@section('content')
<div class="space-y-8">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start gap-4">
        <div>
            <h3 class="text-3xl font-black text-gray-900 tracking-tighter">Monitoring Pengadaan & PO</h3>
            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">Pemantauan & Persetujuan Purchase Order (PO) Logos Coffee</p>
        </div>
    </div>

    {{-- Stats highlights --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-[2rem] border border-gray-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-slate-50 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-0.5">Total Pengajuan</p>
                <p class="text-2xl font-black text-gray-900 tracking-tighter">{{ $purchaseOrders->count() }} PO</p>
            </div>
        </div>
        <div class="bg-white p-6 rounded-[2rem] border border-gray-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-0.5">Menunggu (Pending)</p>
                <p class="text-2xl font-black text-gray-900 tracking-tighter">{{ $purchaseOrders->where('status', 'pending')->count() }} PO</p>
            </div>
        </div>
        <div class="bg-white p-6 rounded-[2rem] border border-gray-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 4H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-2m-4-1v8m0 0l3-3m-3 3L9 8m-5 5h2.586a1 1 0 01.707.293l2.414 2.414a1 1 0 00.707.293h3.172a1 1 0 00.707-.293l2.414-2.414a1 1 0 01.707-.293H20"/></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-0.5">Dipesan (Ordered)</p>
                <p class="text-2xl font-black text-gray-900 tracking-tighter">{{ $purchaseOrders->where('status', 'ordered')->count() }} PO</p>
            </div>
        </div>
        <div class="bg-white p-6 rounded-[2rem] border border-gray-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-0.5">Selesai (Received)</p>
                <p class="text-2xl font-black text-gray-900 tracking-tighter">{{ $purchaseOrders->where('status', 'received')->count() }} PO</p>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="flex flex-wrap gap-2 items-center bg-white p-2 rounded-2xl border border-gray-200">
        <a href="{{ route('owner.purchase-orders.index') }}" class="px-4 py-2 text-xs font-bold rounded-xl transition-all {{ is_null($status) ? 'bg-black text-white' : 'text-gray-500 hover:text-black hover:bg-gray-100' }}">
            Semua PO
        </a>
        <a href="{{ route('owner.purchase-orders.index', ['status' => 'pending']) }}" class="px-4 py-2 text-xs font-bold rounded-xl transition-all {{ $status === 'pending' ? 'bg-amber-500 text-white' : 'text-gray-500 hover:text-black hover:bg-gray-100' }}">
            Draft / Pending
        </a>
        <a href="{{ route('owner.purchase-orders.index', ['status' => 'ordered']) }}" class="px-4 py-2 text-xs font-bold rounded-xl transition-all {{ $status === 'ordered' ? 'bg-blue-600 text-white' : 'text-gray-500 hover:text-black hover:bg-gray-100' }}">
            Dipesan (Ordered)
        </a>
        <a href="{{ route('owner.purchase-orders.index', ['status' => 'received']) }}" class="px-4 py-2 text-xs font-bold rounded-xl transition-all {{ $status === 'received' ? 'bg-emerald-600 text-white' : 'text-gray-500 hover:text-black hover:bg-gray-100' }}">
            Barang Diterima
        </a>
        <a href="{{ route('owner.purchase-orders.index', ['status' => 'cancelled']) }}" class="px-4 py-2 text-xs font-bold rounded-xl transition-all {{ $status === 'cancelled' ? 'bg-rose-600 text-white' : 'text-gray-500 hover:text-black hover:bg-gray-100' }}">
            Dibatalkan
        </a>
    </div>

    {{-- Main Content Table --}}
    <div class="bg-white border border-gray-200 rounded-[2rem] shadow-sm overflow-hidden">
        <div class="p-6 sm:p-8 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-gray-50/50">
            <div>
                <h4 class="font-black text-gray-900 text-lg">Daftar Pengajuan Logistik</h4>
                <p class="text-xs text-gray-400 mt-0.5">Daftar Purchase Order yang dibuat oleh Admin untuk dimonitor dan disetujui Owner</p>
            </div>
        </div>

        @if($purchaseOrders->isEmpty())
        <div class="p-12 text-center">
            <div class="w-16 h-16 bg-gray-50 text-gray-400 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <h5 class="font-bold text-gray-700">Belum Ada Pengajuan PO</h5>
            <p class="text-sm text-gray-400 mt-1 max-w-sm mx-auto">Admin operasional belum menginput data pengajuan PO barang.</p>
        </div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-100 text-[10px] font-black text-gray-400 uppercase tracking-widest bg-gray-50/50">
                        <th class="py-4.5 px-6 sm:px-8">No. PO / Tanggal</th>
                        <th class="py-4.5 px-6">Supplier</th>
                        <th class="py-4.5 px-6">Total Belanja</th>
                        <th class="py-4.5 px-6">Status PO</th>
                        <th class="py-4.5 px-6">Tanggal Diterima</th>
                        <th class="py-4.5 px-6 sm:px-8 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($purchaseOrders as $po)
                    <tr class="hover:bg-gray-50/60 transition-colors group">
                        <td class="py-5 px-6 sm:px-8">
                            <div class="font-bold text-gray-900">{{ $po->po_number }}</div>
                            <div class="text-xs text-gray-400 mt-0.5">{{ $po->created_at->format('d M Y, H:i') }}</div>
                        </td>
                        <td class="py-5 px-6">
                            @if($po->supplier)
                            <div class="font-bold text-gray-800 text-sm">{{ $po->supplier->name }}</div>
                            <div class="text-xs text-gray-400 mt-0.5">{{ $po->supplier->contact_person ?? '-' }}</div>
                            @else
                            <span class="text-gray-400 font-bold text-sm">- Supplier Terhapus -</span>
                            @endif
                        </td>
                        <td class="py-5 px-6">
                            <span class="text-sm font-extrabold text-slate-900">Rp {{ number_format($po->total_amount, 0, ',', '.') }}</span>
                        </td>
                        <td class="py-5 px-6">
                            @if($po->status === 'pending')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-amber-50 text-amber-800 border border-amber-200 text-xs font-bold rounded-full">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                Draft / Pending
                            </span>
                            @elseif($po->status === 'ordered')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-blue-50 text-blue-800 border border-blue-200 text-xs font-bold rounded-full">
                                <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                Dipesan
                            </span>
                            @elseif($po->status === 'received')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 text-emerald-800 border border-emerald-200 text-xs font-bold rounded-full">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Diterima & Lunas
                            </span>
                            @elseif($po->status === 'cancelled')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-rose-50 text-rose-800 border border-rose-200 text-xs font-bold rounded-full">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                Dibatalkan
                            </span>
                            @endif
                        </td>
                        <td class="py-5 px-6 text-sm text-gray-500">
                            {{ $po->purchase_date ? \Carbon\Carbon::parse($po->purchase_date)->format('d M Y') : '-' }}
                        </td>
                        <td class="py-5 px-6 sm:px-8 text-right">
                            <a href="{{ route('owner.purchase-orders.show', $po->id) }}" class="inline-flex items-center gap-1 px-3 py-1.5 border border-gray-200 text-gray-700 hover:text-black hover:bg-gray-100 rounded-xl text-xs font-bold transition-all" title="Detail PO & Persetujuan">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                Detail & Review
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
@endsection

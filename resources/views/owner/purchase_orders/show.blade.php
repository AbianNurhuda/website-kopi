@extends('layouts.owner')
@section('title', 'Review PO ' . $purchaseOrder->po_number)

@section('content')
<div class="space-y-8">

    {{-- Breadcrumbs & Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start gap-4 no-print">
        <div>
            <div class="flex items-center gap-1.5 text-xs font-bold text-gray-400 uppercase tracking-wider">
                <a href="{{ route('owner.purchase-orders.index') }}" class="hover:text-black transition-colors">Monitoring PO</a>
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                <span>Review PO</span>
            </div>
            <h3 class="text-3xl font-black text-gray-900 tracking-tighter mt-1">Review & Persetujuan PO</h3>
            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-0.5">Otorisasi anggaran pengadaan logistik barang oleh Owner</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('owner.purchase-orders.index') }}" class="flex items-center gap-1.5 px-4 py-2.5 border border-gray-200 text-gray-700 text-xs font-bold rounded-xl hover:bg-gray-50 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali
            </a>
            <button onclick="window.print()" class="flex items-center gap-1.5 px-4 py-2.5 bg-black text-white text-xs font-bold rounded-xl hover:bg-gray-800 transition-all shadow-md">
                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Cetak PO
            </button>
        </div>
    </div>

    {{-- Main Split Column --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        {{-- Left Column: Printable Invoice-style PO Sheet --}}
        <div class="lg:col-span-2 space-y-6 print-container">
            <div id="printable-area" class="bg-white border border-gray-200 rounded-[2rem] shadow-sm p-6 sm:p-10 relative overflow-hidden bg-cover">
                
                {{-- Decorative logo/watermark in print --}}
                <div class="absolute right-0 top-0 w-48 h-48 opacity-[0.02] pointer-events-none -mr-8 -mt-8">
                    <svg fill="currentColor" viewBox="0 0 24 24" class="w-full h-full"><path d="M2 21h20v-2H2v2zM20 8h-2V5h2v3zm-3 5H7V5h10v8zm-2-6H9v4h6V7zm5 11H4v-2h16v2z"/></svg>
                </div>

                {{-- PO Sheet Header --}}
                <div class="flex justify-between items-start border-b border-gray-100 pb-8">
                    <div>
                        <h4 class="font-playfair text-2xl font-black text-gray-900 tracking-tight">Logos Coffee</h4>
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mt-0.5">Premium Coffee & Roastery</p>
                        <p class="text-xs text-gray-500 mt-3 leading-relaxed max-w-xs">
                            Jl. Logos Raya No. 42, Blok B3, Jakarta, Indonesia<br>
                            Telepon: +62 821-3456-7890<br>
                            Email: procurement@logoscoffee.com
                        </p>
                    </div>
                    <div class="text-right">
                        <span class="inline-block px-3.5 py-1.5 bg-slate-900 text-white text-[10px] font-black uppercase tracking-wider rounded-xl mb-4">
                            Purchase Order
                        </span>
                        <h5 class="text-lg font-black text-gray-900 tracking-tight">{{ $purchaseOrder->po_number }}</h5>
                        <p class="text-xs text-gray-400 mt-1">Tanggal Order: <strong class="text-gray-700">{{ $purchaseOrder->created_at->format('d/m/Y') }}</strong></p>
                        @if($purchaseOrder->purchase_date)
                        <p class="text-xs text-gray-400 mt-0.5">Tanggal Terima: <strong class="text-emerald-600">{{ \Carbon\Carbon::parse($purchaseOrder->purchase_date)->format('d/m/Y') }}</strong></p>
                        @endif
                    </div>
                </div>

                {{-- Supplier & Shipment Details --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 py-8 border-b border-gray-100">
                    <div>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider mb-2">Ditujukan Kepada (Supplier):</p>
                        @if($purchaseOrder->supplier)
                        <h6 class="font-extrabold text-gray-900 text-sm">{{ $purchaseOrder->supplier->name }}</h6>
                        <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                            PIC: {{ $purchaseOrder->supplier->contact_person ?? '-' }}<br>
                            HP: {{ $purchaseOrder->supplier->phone }}<br>
                            Email: {{ $purchaseOrder->supplier->email ?? '-' }}<br>
                            Alamat: {{ $purchaseOrder->supplier->address ?? '-' }}
                        </p>
                        @else
                        <h6 class="font-extrabold text-rose-600 text-sm">Mitra Supplier Terhapus</h6>
                        <p class="text-xs text-gray-400 mt-1">Mitra ini tidak lagi terdaftar dalam sistem.</p>
                        @endif
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider mb-2">Tujuan Pengiriman & Logistik:</p>
                        <h6 class="font-extrabold text-gray-900 text-sm">Logos Coffee Store</h6>
                        <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                            Penerima: Gudang Cafe / Admin<br>
                            Jl. Logos Raya No. 42, Blok B3, Jakarta, Indonesia<br>
                            Status Pembayaran: <strong class="text-gray-800">Tempo / Tunai (Lunas saat diterima)</strong>
                        </p>
                    </div>
                </div>

                {{-- Item Table --}}
                <div class="py-8">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider mb-4">Daftar Barang Dipesan:</p>
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-200 text-[10px] font-black text-gray-400 uppercase tracking-wider pb-2">
                                <th class="pb-2">Deskripsi Barang</th>
                                <th class="pb-2 text-right">Jumlah</th>
                                <th class="pb-2 text-center">Satuan</th>
                                <th class="pb-2 text-right">Harga Satuan</th>
                                <th class="pb-2 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($purchaseOrder->items as $item)
                            <tr>
                                <td class="py-3.5 text-sm font-bold text-gray-900">{{ $item->item_name }}</td>
                                <td class="py-3.5 text-sm font-semibold text-gray-700 text-right">{{ $item->quantity }}</td>
                                <td class="py-3.5 text-sm font-semibold text-gray-500 text-center">{{ $item->unit }}</td>
                                <td class="py-3.5 text-sm font-semibold text-gray-700 text-right">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                <td class="py-3.5 text-sm font-bold text-gray-900 text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Summary & Notes --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 pt-6 border-t border-gray-100">
                    <div>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider mb-2">Catatan Tambahan (Notes):</p>
                        <p class="text-xs text-gray-600 italic bg-gray-50 p-4 rounded-2xl border border-gray-100 leading-relaxed">
                            {{ $purchaseOrder->notes ? $purchaseOrder->notes : 'Tidak ada catatan tambahan untuk pesanan ini.' }}
                        </p>
                    </div>
                    <div class="bg-gray-50 p-6 rounded-2xl border border-gray-100 space-y-4">
                        <div class="flex justify-between items-center text-xs text-gray-500 border-b border-gray-200/60 pb-3">
                            <span>Subtotal Items</span>
                            <span class="font-bold text-gray-900">Rp {{ number_format($purchaseOrder->total_amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center text-xs text-gray-500 border-b border-gray-200/60 pb-3">
                            <span>Pajak & Ongkir (PPN 0%)</span>
                            <span class="font-bold text-gray-900">Rp 0</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-xs font-bold text-gray-900 uppercase">Grand Total</span>
                            <span class="text-xl font-black text-slate-900">Rp {{ number_format($purchaseOrder->total_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                {{-- Signatures for Printing --}}
                <div class="hidden print:grid grid-cols-2 gap-8 pt-16 text-center text-xs">
                    <div>
                        <p class="text-gray-400 uppercase font-bold tracking-wider text-[9px] mb-12">Disetujui Oleh (Owner),</p>
                        <p class="font-bold text-gray-900 border-t border-gray-300 pt-2 inline-block px-8">{{ auth()->user()->name ?? 'Owner Logos Coffee' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 uppercase font-bold tracking-wider text-[9px] mb-12">Diterima & Disetujui Oleh (Supplier),</p>
                        <p class="font-bold text-gray-900 border-t border-gray-300 pt-2 inline-block px-8">{{ $purchaseOrder->supplier->name ?? 'Mitra Rekanan' }}</p>
                    </div>
                </div>

            </div>
        </div>

        {{-- Right Column: Status Tracker & Approval Management --}}
        <div class="space-y-6 no-print">
            
            {{-- Workflow Card --}}
            <div class="bg-white border border-gray-200 rounded-[2rem] shadow-sm p-6 sm:p-8">
                <h4 class="font-black text-gray-900 text-base mb-6">Otorisasi & Status PO</h4>
                
                {{-- Steps Progress Visualizer --}}
                <div class="space-y-8 relative before:absolute before:left-3 before:top-2 before:bottom-2 before:w-0.5 before:bg-gray-100">
                    
                    {{-- Step 1 --}}
                    <div class="flex gap-4 relative">
                        <div class="w-6.5 h-6.5 rounded-full shrink-0 flex items-center justify-center text-xs font-bold z-10 bg-emerald-500 text-white shadow-sm">
                            ✓
                        </div>
                        <div>
                            <h5 class="text-xs font-extrabold text-gray-900">PO Diajukan Admin</h5>
                            <p class="text-[10px] text-gray-400 mt-0.5">Diajukan pada {{ $purchaseOrder->created_at->format('d M Y, H:i') }}</p>
                        </div>
                    </div>

                    {{-- Step 2 --}}
                    <div class="flex gap-4 relative">
                        @if($purchaseOrder->status !== 'pending')
                        <div class="w-6.5 h-6.5 rounded-full shrink-0 flex items-center justify-center text-xs font-bold z-10 bg-emerald-500 text-white shadow-sm">
                            ✓
                        </div>
                        @else
                        <div class="w-6.5 h-6.5 rounded-full shrink-0 flex items-center justify-center text-xs font-bold z-10 bg-amber-100 text-amber-700 border border-amber-200 shadow-sm animate-pulse">
                            2
                        </div>
                        @endif
                        <div>
                            <h5 class="text-xs font-extrabold {{ $purchaseOrder->status !== 'pending' ? 'text-gray-900' : 'text-amber-700' }}">Persetujuan Owner</h5>
                            <p class="text-[10px] text-gray-400 mt-0.5">Otorisasi agar PO dapat diterbitkan dan dikirim ke supplier</p>
                            
                            @if($purchaseOrder->status === 'pending')
                            <form action="{{ route('owner.purchase-orders.status', $purchaseOrder->id) }}" method="POST" class="mt-2.5">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="ordered">
                                <button type="submit" class="px-3.5 py-1.5 bg-amber-500 hover:bg-amber-600 text-white text-[10px] font-black rounded-lg transition-colors shadow-sm">
                                    Setujui & Kirim ke Supplier
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>

                    {{-- Step 3 --}}
                    <div class="flex gap-4 relative">
                        @if($purchaseOrder->status === 'received')
                        <div class="w-6.5 h-6.5 rounded-full shrink-0 flex items-center justify-center text-xs font-bold z-10 bg-emerald-500 text-white shadow-sm">
                            ✓
                        </div>
                        @else
                        <div class="w-6.5 h-6.5 rounded-full shrink-0 flex items-center justify-center text-xs font-bold z-10 bg-gray-100 text-gray-400 border border-gray-200 shadow-sm">
                            3
                        </div>
                        @endif
                        <div>
                            <h5 class="text-xs font-extrabold {{ $purchaseOrder->status === 'received' ? 'text-emerald-700' : 'text-gray-500' }}">Verifikasi Penerimaan Barang</h5>
                            <p class="text-[10px] text-gray-400 mt-0.5">Konfirmasi bahwa logistik barang telah sampai lunas</p>
                            
                            @if($purchaseOrder->status === 'ordered')
                            <form action="{{ route('owner.purchase-orders.status', $purchaseOrder->id) }}" method="POST" class="mt-2.5" onsubmit="return confirm('Menandai diterima akan mencatat pengeluaran PO ini pada Laporan Rekap Pembelian Owner. Lanjutkan?')">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="received">
                                <button type="submit" class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-[10px] font-black rounded-lg transition-colors shadow-sm">
                                    Setujui Penerimaan & Catat Lunas
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>

                </div>

                {{-- Cancel Action --}}
                @if($purchaseOrder->status !== 'received' && $purchaseOrder->status !== 'cancelled')
                <div class="border-t border-gray-100 mt-8 pt-6">
                    <form action="{{ route('owner.purchase-orders.status', $purchaseOrder->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menolak/membatalkan Purchase Order ini?')">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="cancelled">
                        <button type="submit" class="w-full py-2.5 border border-rose-200 text-rose-700 hover:bg-rose-50 rounded-xl text-xs font-bold transition-all text-center">
                            Tolak / Batalkan PO ini
                        </button>
                    </form>
                </div>
                @endif
            </div>

            {{-- Summary of Actions / Details Info --}}
            <div class="bg-slate-50 border border-gray-200 rounded-[2rem] p-6 sm:p-8 space-y-4">
                <h5 class="text-xs font-black text-gray-400 uppercase tracking-widest">Informasi Otorisasi</h5>
                
                <div class="space-y-3.5 text-xs">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Diajukan Oleh</span>
                        <strong class="text-gray-800">Admin Gudang</strong>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Metode Otorisasi</span>
                        <strong class="text-gray-800">Persetujuan Owner Panel</strong>
                    </div>
                    @if($purchaseOrder->status === 'received')
                    <div class="flex justify-between">
                        <span class="text-gray-500">Tercatat Laporan</span>
                        <span class="text-emerald-700 font-bold">Ya (Belanja Lunas)</span>
                    </div>
                    @else
                    <div class="flex justify-between">
                        <span class="text-gray-500">Tercatat Laporan</span>
                        <span class="text-gray-400 font-bold">Belum (Menunggu Persetujuan)</span>
                    </div>
                    @endif
                </div>
            </div>

        </div>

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
        #printable-area {
            border: none !important;
            box-shadow: none !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        .print-container {
            width: 100% !important;
            max-width: 100% !important;
            float: none !important;
        }
        .grid {
            display: block !important;
        }
        .lg\:col-span-2 {
            width: 100% !important;
        }
    }
</style>
@endsection

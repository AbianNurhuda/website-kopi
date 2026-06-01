@extends('layouts.admin')
@section('title', 'Buat PO Baru')

@section('content')
<div class="space-y-8" x-data="{
    items: [
        { item_name: '', quantity: 1, unit: 'Kg', unit_price: 0 }
    ],
    addItem() {
        this.items.push({ item_name: '', quantity: 1, unit: 'Kg', unit_price: 0 });
    },
    removeItem(index) {
        if (this.items.length > 1) {
            this.items.splice(index, 1);
        } else {
            alert('Minimal harus ada 1 item barang yang dipesan.');
        }
    },
    calculateSubtotal(item) {
        return (item.quantity * item.unit_price) || 0;
    },
    calculateTotal() {
        return this.items.reduce((sum, item) => sum + this.calculateSubtotal(item), 0);
    },
    formatNumber(num) {
        return new Intl.NumberFormat('id-ID').format(num);
    }
}">

    {{-- Breadcrumbs & Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start gap-4">
        <div>
            <div class="flex items-center gap-1.5 text-xs font-bold text-gray-400 uppercase tracking-wider">
                <a href="{{ route('admin.purchase-orders.index') }}" class="hover:text-black transition-colors">Pengadaan & PO</a>
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                <span>Buat PO Baru</span>
            </div>
            <h3 class="text-3xl font-black text-gray-900 tracking-tighter mt-1">Buat Purchase Order</h3>
            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-0.5">Form pengajuan pemesanan logistik barang ke supplier (Admin)</p>
        </div>
        <a href="{{ route('admin.purchase-orders.index') }}" class="flex items-center gap-1.5 px-4 py-2.5 border border-gray-200 text-gray-700 text-xs font-bold rounded-xl hover:bg-gray-50 transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali
        </a>
    </div>

    {{-- Form Container --}}
    <form action="{{ route('admin.purchase-orders.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            {{-- Left: Items Table Section --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white border border-gray-200 rounded-[2rem] shadow-sm overflow-hidden">
                    <div class="p-6 sm:p-8 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                        <div>
                            <h4 class="font-black text-gray-900 text-base">Daftar Item Barang</h4>
                            <p class="text-xs text-gray-400 mt-0.5">Masukkan daftar produk/bahan baku yang ingin dipesan</p>
                        </div>
                        <button type="button" @click="addItem()" class="flex items-center gap-1.5 px-3 py-1.5 bg-black hover:bg-gray-800 text-white text-xs font-bold rounded-xl transition-all">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                            Tambah Baris
                        </button>
                    </div>

                    <div class="p-6 sm:p-8">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse min-w-[600px]">
                                <thead>
                                    <tr class="border-b border-gray-100 text-[10px] font-black text-gray-400 uppercase tracking-widest pb-3">
                                        <th class="pb-3 w-5/12 pr-4">Nama Barang <span class="text-red-500">*</span></th>
                                        <th class="pb-3 w-2/12 pr-4">Jumlah <span class="text-red-500">*</span></th>
                                        <th class="pb-3 w-2/12 pr-4">Satuan <span class="text-red-500">*</span></th>
                                        <th class="pb-3 w-3/12 pr-4">Harga Satuan (Rp) <span class="text-red-500">*</span></th>
                                        <th class="pb-3 w-2/12 text-right">Subtotal (Rp)</th>
                                        <th class="pb-3 w-1/12 text-right"></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <template x-for="(item, index) in items" :key="index">
                                        <tr class="group">
                                            <td class="py-4 pr-4">
                                                <input type="text" :name="'items['+index+'][item_name]'" required x-model="item.item_name" placeholder="Contoh: Biji Kopi Gayo 1kg" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-xs font-semibold focus:bg-white focus:ring-2 focus:ring-black/5 focus:border-black transition-all">
                                            </td>
                                            <td class="py-4 pr-4">
                                                <input type="number" :name="'items['+index+'][quantity]'" min="1" required x-model.number="item.quantity" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-xs font-semibold focus:bg-white focus:ring-2 focus:ring-black/5 focus:border-black transition-all">
                                            </td>
                                            <td class="py-4 pr-4">
                                                <select :name="'items['+index+'][unit]'" required x-model="item.unit" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-xs font-semibold focus:bg-white focus:ring-2 focus:ring-black/5 focus:border-black transition-all">
                                                    <option value="Kg">Kg (Kilogram)</option>
                                                    <option value="Gr">Gr (Gram)</option>
                                                    <option value="Liter">Liter</option>
                                                    <option value="Pcs">Pcs (Pieces)</option>
                                                    <option value="Box">Box / Kardus</option>
                                                    <option value="Pack">Pack / Bungkus</option>
                                                    <option value="Lusin">Lusin</option>
                                                </select>
                                            </td>
                                            <td class="py-4 pr-4">
                                                <input type="number" :name="'items['+index+'][unit_price]'" min="0" required x-model.number="item.unit_price" placeholder="Harga" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-xs font-semibold focus:bg-white focus:ring-2 focus:ring-black/5 focus:border-black transition-all">
                                            </td>
                                            <td class="py-4 text-right font-bold text-xs text-gray-800">
                                                Rp <span x-text="formatNumber(calculateSubtotal(item))"></span>
                                            </td>
                                            <td class="py-4 text-right pl-3">
                                                <button type="button" @click="removeItem(index)" class="p-1.5 text-gray-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-all" title="Hapus Item">
                                                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right: Supplier & Totals Sidebar Section --}}
            <div class="space-y-6">
                
                {{-- Supplier Select Card --}}
                <div class="bg-white border border-gray-200 rounded-[2rem] shadow-sm p-6 sm:p-8">
                    <h4 class="font-black text-gray-900 text-base mb-4">Informasi Pengadaan</h4>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Pilih Supplier <span class="text-red-500">*</span></label>
                            <select name="supplier_id" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-semibold focus:bg-white focus:ring-2 focus:ring-black/10 focus:border-black transition-all">
                                <option value="" disabled selected>-- Pilih Mitra Supplier --</option>
                                @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}">{{ $supplier->name }} ({{ $supplier->contact_person ?? 'No PIC' }})</option>
                                @endforeach
                            </select>
                            @if($suppliers->isEmpty())
                            <p class="text-xs text-rose-600 mt-2 font-medium">Anda belum mendaftarkan supplier. <a href="{{ route('admin.suppliers.index') }}" class="underline font-bold">Kelola Supplier di sini</a></p>
                            @endif
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Catatan Tambahan (Notes)</label>
                            <textarea name="notes" rows="4" placeholder="Tulis instruksi khusus, rincian pembayaran tempo, dll..." class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:bg-white focus:ring-2 focus:ring-black/10 focus:border-black transition-all resize-none"></textarea>
                        </div>
                    </div>
                </div>

                {{-- Summary Card --}}
                <div class="bg-slate-900 border border-slate-800 rounded-[2rem] shadow-sm p-6 sm:p-8 text-white">
                    <h4 class="font-black text-white text-base mb-4 tracking-tight">Ringkasan Anggaran</h4>
                    
                    <div class="space-y-4 border-b border-slate-800 pb-5">
                        <div class="flex justify-between text-xs text-slate-400">
                            <span>Total Item Barang</span>
                            <span class="font-bold text-white" x-text="items.length"></span>
                        </div>
                        <div class="flex justify-between text-xs text-slate-400">
                            <span>Porsi Pengadaan</span>
                            <span class="font-bold text-white">Purchase Order (PO)</span>
                        </div>
                    </div>

                    <div class="pt-5 space-y-5">
                        <div class="flex justify-between items-baseline">
                            <span class="text-xs text-slate-400">Estimasi Total Belanja</span>
                            <div class="text-right">
                                <span class="text-xs text-amber-500 font-bold">Rp</span>
                                <span class="text-2xl font-black text-white tracking-tighter" x-text="formatNumber(calculateTotal())"></span>
                            </div>
                        </div>

                        <div class="space-y-3 pt-2">
                            <button type="submit" :disabled="calculateTotal() === 0" class="w-full flex items-center justify-center gap-2 py-3.5 bg-white text-slate-950 text-sm font-black rounded-xl hover:bg-slate-100 transition-all shadow-lg shadow-white/5 active:scale-98 disabled:opacity-50 disabled:pointer-events-none">
                                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Buat & Simpan PO
                            </button>
                            <a href="{{ route('admin.purchase-orders.index') }}" class="w-full block text-center py-3 text-slate-400 hover:text-white text-xs font-bold transition-colors">
                                Batalkan Pengajuan
                            </a>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </form>

</div>
@endsection

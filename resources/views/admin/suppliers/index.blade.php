@extends('layouts.admin')
@section('title', 'Kelola Supplier')

@section('content')
<div class="space-y-8" x-data="{ addModalOpen: false, editModalOpen: false, currentSupplier: {} }">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start gap-4">
        <div>
            <h3 class="text-3xl font-black text-gray-900 tracking-tighter">Manajemen Supplier</h3>
            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">Daftar Mitra Penyedia Bahan Baku & Barang (Admin)</p>
        </div>
        <button @click="addModalOpen = true" class="flex items-center gap-2 px-5 py-3 bg-black text-white text-sm font-black rounded-2xl hover:bg-gray-800 transition-all shadow-lg shadow-black/10 hover:-translate-y-0.5">
            <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
            Tambah Supplier
        </button>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-[2rem] border border-gray-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-0.5">Total Supplier</p>
                <p class="text-2xl font-black text-gray-900 tracking-tighter">{{ $suppliers->count() }} Mitra</p>
            </div>
        </div>
        <div class="bg-white p-6 rounded-[2rem] border border-gray-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-0.5">Total Transaksi PO</p>
                <p class="text-2xl font-black text-gray-900 tracking-tighter">{{ $suppliers->sum('purchase_orders_count') }} Order</p>
            </div>
        </div>
        <div class="bg-white p-6 rounded-[2rem] border border-gray-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-0.5">Supplier Aktif</p>
                <p class="text-2xl font-black text-gray-900 tracking-tighter">{{ $suppliers->filter(fn($s) => $s->purchase_orders_count > 0)->count() }} Aktif</p>
            </div>
        </div>
    </div>

    {{-- Main Content Card --}}
    <div class="bg-white border border-gray-200 rounded-[2rem] shadow-sm overflow-hidden">
        <div class="p-6 sm:p-8 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-gray-50/50">
            <div>
                <h4 class="font-black text-gray-900 text-lg">Daftar Rekanan Supplier</h4>
                <p class="text-xs text-gray-400 mt-0.5">Kelola informasi detail kontak dan riwayat kerja sama supplier</p>
            </div>
        </div>

        @if($suppliers->isEmpty())
        <div class="p-12 text-center">
            <div class="w-16 h-16 bg-gray-50 text-gray-400 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
            <h5 class="font-bold text-gray-700">Belum Ada Supplier</h5>
            <p class="text-sm text-gray-400 mt-1 max-w-sm mx-auto">Mulai daftarkan supplier untuk keperluan pemesanan/pengadaan barang kebutuhan cafe.</p>
            <button @click="addModalOpen = true" class="mt-4 px-4 py-2 bg-slate-900 text-white rounded-xl text-xs font-bold hover:bg-slate-800 transition-colors">
                Tambah Supplier Pertama
            </button>
        </div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-100 text-[10px] font-black text-gray-400 uppercase tracking-widest bg-gray-50/50">
                        <th class="py-4.5 px-6 sm:px-8">Nama Supplier</th>
                        <th class="py-4.5 px-6">Kontak Person</th>
                        <th class="py-4.5 px-6">Telepon / WhatsApp</th>
                        <th class="py-4.5 px-6">Email</th>
                        <th class="py-4.5 px-6">Total PO</th>
                        <th class="py-4.5 px-6 sm:px-8 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($suppliers as $supplier)
                    <tr class="hover:bg-gray-50/60 transition-colors group">
                        <td class="py-5 px-6 sm:px-8">
                            <div class="font-bold text-gray-900">{{ $supplier->name }}</div>
                            <div class="text-xs text-gray-400 mt-0.5 truncate max-w-xs" title="{{ $supplier->address ?? '-' }}">{{ $supplier->address ?? '-' }}</div>
                        </td>
                        <td class="py-5 px-6">
                            <span class="text-sm font-medium text-gray-700">{{ $supplier->contact_person ?? '-' }}</span>
                        </td>
                        <td class="py-5 px-6">
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $supplier->phone) }}" target="_blank" class="inline-flex items-center gap-1 text-sm font-medium text-emerald-600 hover:text-emerald-700 transition-colors">
                                <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12.012 2c-5.506 0-9.989 4.478-9.99 9.984a9.96 9.96 0 0 0 1.335 4.978L2 22l5.197-1.36a9.944 9.944 0 0 0 4.814 1.238h.005c5.504 0 9.99-4.478 9.99-9.986 0-2.67-1.037-5.178-2.924-7.067C17.194 3.036 14.685 2 12.012 2zm5.836 14.199c-.247.694-1.427 1.258-1.954 1.312-.48.049-.961.229-3.081-.601-2.709-1.062-4.453-3.83-4.589-4.01-.135-.181-1.097-1.458-1.097-2.781 0-1.323.689-1.974.936-2.236.246-.261.541-.326.72-.326.18 0 .36.002.518.01.164.009.385-.062.602.459.224.539.768 1.874.835 2.01.068.136.113.294.023.475-.09.18-.135.294-.271.453-.136.159-.285.355-.407.476-.136.136-.278.285-.12.556.158.271.7 1.144 1.502 1.859.103.092.204.183.303.27 1.035.918 1.88 1.157 2.15 1.293.27.136.429.113.588-.068.16-.181.678-.793.858-1.064.18-.272.36-.227.608-.136.247.09 1.57.739 1.84.875.27.135.45.203.518.316.068.113.068.653-.18 1.347z"/></svg>
                                {{ $supplier->phone }}
                            </a>
                        </td>
                        <td class="py-5 px-6">
                            @if($supplier->email)
                            <a href="mailto:{{ $supplier->email }}" class="text-sm font-medium text-slate-600 hover:text-black transition-colors">{{ $supplier->email }}</a>
                            @else
                            <span class="text-gray-400 font-medium">-</span>
                            @endif
                        </td>
                        <td class="py-5 px-6">
                            <span class="inline-flex items-center justify-center px-3 py-1 bg-slate-100 text-slate-800 text-xs font-bold rounded-full">
                                {{ $supplier->purchase_orders_count }} PO
                            </span>
                        </td>
                        <td class="py-5 px-6 sm:px-8 text-right">
                            <div class="flex items-center justify-end gap-2.5">
                                <button @click="currentSupplier = {{ json_encode($supplier) }}; editModalOpen = true" class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all">
                                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                <form action="{{ route('admin.suppliers.destroy', $supplier->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus supplier {{ $supplier->name }}? Semua data riwayat PO tidak akan terhapus, tetapi relasi akan menjadi kosong.')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-gray-400 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition-all">
                                        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>

    {{-- Add Supplier Modal --}}
    <div x-show="addModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" x-cloak x-transition>
        <div @click.away="addModalOpen = false" class="bg-white rounded-[2rem] w-full max-w-lg border border-gray-100 shadow-2xl overflow-hidden" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
            <div class="p-6 sm:p-8 border-b border-gray-100 bg-gray-50 flex items-center justify-between">
                <div>
                    <h4 class="font-black text-gray-900 text-lg">Tambah Supplier Baru</h4>
                    <p class="text-xs text-gray-400 mt-0.5">Daftarkan supplier baru untuk pengadaan barang</p>
                </div>
                <button @click="addModalOpen = false" class="p-1.5 rounded-xl hover:bg-gray-200 text-gray-400 hover:text-gray-700 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form action="{{ route('admin.suppliers.store') }}" method="POST" class="p-6 sm:p-8 space-y-5">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Nama Supplier <span class="text-red-500">*</span></label>
                    <input type="text" name="name" required placeholder="Contoh: PT Sumber Pangan Abadi" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:bg-white focus:ring-2 focus:ring-black/10 focus:border-black transition-all">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Kontak Person (Nama PIC)</label>
                        <input type="text" name="contact_person" placeholder="Contoh: Budi Santoso" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:bg-white focus:ring-2 focus:ring-black/10 focus:border-black transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Telepon/WhatsApp <span class="text-red-500">*</span></label>
                        <input type="text" name="phone" required placeholder="Contoh: 08123456789" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:bg-white focus:ring-2 focus:ring-black/10 focus:border-black transition-all">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Email Supplier</label>
                    <input type="email" name="email" placeholder="Contoh: supplier@mail.com" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:bg-white focus:ring-2 focus:ring-black/10 focus:border-black transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Alamat Lengkap</label>
                    <textarea name="address" rows="3" placeholder="Masukkan alamat lengkap kantor atau gudang supplier..." class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:bg-white focus:ring-2 focus:ring-black/10 focus:border-black transition-all resize-none"></textarea>
                </div>
                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" @click="addModalOpen = false" class="px-5 py-3 border border-gray-200 text-gray-700 text-sm font-bold rounded-xl hover:bg-gray-50 transition-colors">Batal</button>
                    <button type="submit" class="px-5 py-3 bg-black text-white text-sm font-black rounded-xl hover:bg-gray-800 transition-colors">Simpan Supplier</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit Supplier Modal --}}
    <div x-show="editModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" x-cloak x-transition>
        <div @click.away="editModalOpen = false" class="bg-white rounded-[2rem] w-full max-w-lg border border-gray-100 shadow-2xl overflow-hidden" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
            <div class="p-6 sm:p-8 border-b border-gray-100 bg-gray-50 flex items-center justify-between">
                <div>
                    <h4 class="font-black text-gray-900 text-lg">Edit Data Supplier</h4>
                    <p class="text-xs text-gray-400 mt-0.5">Perbarui informasi kontak detail supplier</p>
                </div>
                <button @click="editModalOpen = false" class="p-1.5 rounded-xl hover:bg-gray-200 text-gray-400 hover:text-gray-700 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form :action="'{{ url('admin/suppliers') }}/' + currentSupplier.id" method="POST" class="p-6 sm:p-8 space-y-5">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Nama Supplier <span class="text-red-500">*</span></label>
                    <input type="text" name="name" required :value="currentSupplier.name" placeholder="PT Sumber Pangan Abadi" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:bg-white focus:ring-2 focus:ring-black/10 focus:border-black transition-all">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Kontak Person (Nama PIC)</label>
                        <input type="text" name="contact_person" :value="currentSupplier.contact_person" placeholder="Budi Santoso" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:bg-white focus:ring-2 focus:ring-black/10 focus:border-black transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Telepon/WhatsApp <span class="text-red-500">*</span></label>
                        <input type="text" name="phone" required :value="currentSupplier.phone" placeholder="08123456789" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:bg-white focus:ring-2 focus:ring-black/10 focus:border-black transition-all">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Email Supplier</label>
                    <input type="email" name="email" :value="currentSupplier.email" placeholder="supplier@mail.com" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:bg-white focus:ring-2 focus:ring-black/10 focus:border-black transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Alamat Lengkap</label>
                    <textarea name="address" rows="3" :value="currentSupplier.address" placeholder="Masukkan alamat lengkap..." class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:bg-white focus:ring-2 focus:ring-black/10 focus:border-black transition-all resize-none"></textarea>
                </div>
                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" @click="editModalOpen = false" class="px-5 py-3 border border-gray-200 text-gray-700 text-sm font-bold rounded-xl hover:bg-gray-50 transition-colors">Batal</button>
                    <button type="submit" class="px-5 py-3 bg-black text-white text-sm font-black rounded-xl hover:bg-gray-800 transition-colors">Perbarui Supplier</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection

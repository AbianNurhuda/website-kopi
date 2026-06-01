@extends('layouts.admin')
@section('title', 'Manajemen Pengeluaran')

@section('content')
<div class="space-y-8">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h3 class="text-3xl font-black text-gray-900 tracking-tighter">Pengeluaran</h3>
            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">Catat Beban Operasional</p>
        </div>
        <button onclick="document.getElementById('modal-add-expense').classList.remove('hidden')" class="px-6 py-3 bg-black text-white font-bold rounded-xl hover:bg-gray-800 transition-colors shadow-lg shadow-black/20">
            + Catat Pengeluaran
        </button>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 text-emerald-600 px-6 py-4 rounded-xl font-bold border border-emerald-100">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white border border-gray-200 rounded-[2.5rem] shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-8 py-5 text-xs font-black text-gray-400 uppercase tracking-widest">Tanggal</th>
                        <th class="px-8 py-5 text-xs font-black text-gray-400 uppercase tracking-widest">Kategori</th>
                        <th class="px-8 py-5 text-xs font-black text-gray-400 uppercase tracking-widest">Catatan</th>
                        <th class="px-8 py-5 text-xs font-black text-gray-400 uppercase tracking-widest text-right">Nominal</th>
                        <th class="px-8 py-5 text-xs font-black text-gray-400 uppercase tracking-widest text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($expenses as $expense)
                    <tr class="hover:bg-gray-50/50 transition-colors group">
                        <td class="px-8 py-5">
                            <p class="font-bold text-gray-900">{{ \Carbon\Carbon::parse($expense->expense_date)->format('d M Y') }}</p>
                        </td>
                        <td class="px-8 py-5">
                            <span class="px-3 py-1 bg-gray-100 text-gray-600 rounded-lg text-xs font-bold">{{ $expense->category }}</span>
                        </td>
                        <td class="px-8 py-5">
                            <p class="text-sm text-gray-500">{{ $expense->note ?: '-' }}</p>
                        </td>
                        <td class="px-8 py-5 text-right">
                            <p class="font-black text-red-500">Rp {{ number_format($expense->amount, 0, ',', '.') }}</p>
                        </td>
                        <td class="px-8 py-5 text-right">
                            <form action="{{ route('admin.expenses.destroy', $expense) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus data pengeluaran ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-bold text-red-500 hover:text-red-700">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-16 text-center">
                            <p class="text-gray-400 font-medium">Belum ada data pengeluaran dicatat.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div id="modal-add-expense" class="hidden fixed inset-0 z-50 overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity bg-gray-900/50 backdrop-blur-sm" onclick="document.getElementById('modal-add-expense').classList.add('hidden')"></div>
        <div class="inline-block w-full max-w-md p-8 my-8 overflow-hidden text-left align-middle transition-all transform bg-white shadow-2xl rounded-[2.5rem] sm:align-middle relative z-10">
            <h3 class="text-2xl font-black text-gray-900 tracking-tighter mb-6">Tambah Pengeluaran</h3>
            <form action="{{ route('admin.expenses.store') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Tanggal</label>
                    <input type="date" name="expense_date" required value="{{ date('Y-m-d') }}" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-black focus:border-black outline-none font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Kategori</label>
                    <select name="category" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-black focus:border-black outline-none font-medium text-gray-700">
                        <option value="Operasional">Operasional (Listrik, Air, dll)</option>
                        <option value="Bahan Baku">Bahan Baku Mentah</option>
                        <option value="Gaji">Gaji Karyawan</option>
                        <option value="Lain-lain">Lain-lain</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Nominal (Rp)</label>
                    <input type="number" name="amount" required min="0" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-black focus:border-black outline-none font-black text-xl">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Catatan (Opsional)</label>
                    <textarea name="note" rows="2" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-black focus:border-black outline-none font-medium"></textarea>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="button" onclick="document.getElementById('modal-add-expense').classList.add('hidden')" class="flex-1 px-6 py-3 bg-gray-100 text-gray-600 font-bold rounded-xl hover:bg-gray-200 transition-colors">Batal</button>
                    <button type="submit" class="flex-1 px-6 py-3 bg-black text-white font-bold rounded-xl hover:bg-gray-800 transition-colors">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

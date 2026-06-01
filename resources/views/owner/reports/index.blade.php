@extends('layouts.owner')
@section('title', 'Laporan Penjualan')

@section('content')
<div class="space-y-8">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h3 class="text-3xl font-black text-gray-900 tracking-tighter">Laporan Penjualan</h3>
            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">Analitik Bisnis Logos Coffee</p>
        </div>
        <div class="flex gap-2">
            @foreach(['daily'=>'Harian','weekly'=>'Mingguan','monthly'=>'Bulanan','yearly'=>'Tahunan'] as $key => $label)
            <a href="{{ route('owner.reports.index', ['period' => $key]) }}"
               class="px-4 py-2.5 text-xs font-bold rounded-xl transition-all {{ $period === $key ? 'bg-black text-white shadow-lg shadow-black/10' : 'bg-white text-gray-500 border border-gray-200 hover:bg-gray-50' }}">
               {{ $label }}
            </a>
            @endforeach
        </div>
    </div>

    {{-- PnL Summary Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-[2rem] border border-gray-200 shadow-sm">
            <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2">Penjualan Kotor (Gross)</p>
            <p class="text-2xl font-black text-gray-900 tracking-tighter">Rp {{ number_format($totalSubtotal, 0, ',', '.') }}</p>
            <p class="text-xs text-gray-400 font-medium mt-1">Belum dipotong HPP & Pajak</p>
        </div>
        <div class="bg-white p-6 rounded-[2rem] border border-gray-200 shadow-sm">
            <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2">Harga Pokok Penjualan (HPP)</p>
            <p class="text-2xl font-black text-red-500 tracking-tighter">- Rp {{ number_format($totalCOGS, 0, ',', '.') }}</p>
            <p class="text-xs text-gray-400 font-medium mt-1">Modal bahan baku</p>
        </div>
        <div class="bg-white p-6 rounded-[2rem] border border-gray-200 shadow-sm">
            <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2">Total Pajak PB1 (10%)</p>
            <p class="text-2xl font-black text-orange-500 tracking-tighter">Rp {{ number_format($totalTax, 0, ',', '.') }}</p>
            <p class="text-xs text-gray-400 font-medium mt-1">Titipan Pajak</p>
        </div>
        <div class="bg-white p-6 rounded-[2rem] border border-gray-200 shadow-sm">
            <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2">Pengeluaran (Expenses)</p>
            <p class="text-2xl font-black text-red-500 tracking-tighter">- Rp {{ number_format($totalExpenses, 0, ',', '.') }}</p>
            <p class="text-xs text-gray-400 font-medium mt-1">Beban operasional</p>
        </div>
    </div>

    <div class="bg-black p-8 rounded-[2.5rem] shadow-xl text-white flex flex-col sm:flex-row justify-between items-center gap-4">
        <div>
            <p class="text-xs font-bold text-gray-400 uppercase tracking-[0.2em] mb-1">Laba Bersih (Net Profit)</p>
            <p class="text-4xl font-black tracking-tighter">Rp {{ number_format($netProfit, 0, ',', '.') }}</p>
        </div>
        <div class="text-right">
            <p class="text-sm font-medium text-gray-400">Laba Kotor: Rp {{ number_format($grossProfit, 0, ',', '.') }}</p>
            <p class="text-xs text-gray-500 mt-1">{{ $totalOrders }} Pesanan Diselesaikan</p>
        </div>
    </div>

    {{-- Cetak Laporan Quick Actions --}}
    <div class="bg-white p-8 rounded-[2.5rem] border border-gray-200 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div>
            <h4 class="font-black text-gray-900 text-lg tracking-tight">🖨️ Cetak & Ekspor Laporan</h4>
            <p class="text-xs text-gray-400 font-medium mt-1">Unduh data keuangan resmi dalam format siap cetak (PDF) atau format lembar kerja Excel.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <!-- Pemasukan -->
            <div class="flex rounded-2xl overflow-hidden border border-emerald-100 shadow-sm hover:-translate-y-0.5 transition-all">
                <a href="{{ route('owner.financial.income', ['start_date' => $startDate, 'end_date' => $endDate]) }}" target="_blank"
                   class="inline-flex items-center gap-2 px-4 py-3 bg-emerald-50 hover:bg-emerald-100/80 text-emerald-800 text-xs font-bold border-r border-emerald-100 transition-all">
                   <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                   Cetak Pemasukan
                </a>
                <a href="{{ route('owner.financial.income.export', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
                   class="inline-flex items-center justify-center px-3 bg-emerald-600 hover:bg-emerald-700 text-white transition-all" title="Unduh Excel">
                   <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="stroke-width: 2.5px;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </a>
            </div>

            <!-- Pengeluaran -->
            <div class="flex rounded-2xl overflow-hidden border border-rose-100 shadow-sm hover:-translate-y-0.5 transition-all">
                <a href="{{ route('owner.financial.expenses', ['start_date' => $startDate, 'end_date' => $endDate]) }}" target="_blank"
                   class="inline-flex items-center gap-2 px-4 py-3 bg-rose-50 hover:bg-rose-100/80 text-rose-800 text-xs font-bold border-r border-rose-100 transition-all">
                   <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"/></svg>
                   Cetak Pengeluaran
                </a>
                <a href="{{ route('owner.financial.expenses.export', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
                   class="inline-flex items-center justify-center px-3 bg-rose-600 hover:bg-rose-700 text-white transition-all" title="Unduh Excel">
                   <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="stroke-width: 2.5px;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </a>
            </div>

            <!-- Arus Kas -->
            <div class="flex rounded-2xl overflow-hidden border border-slate-700 shadow-md hover:-translate-y-0.5 transition-all">
                <a href="{{ route('owner.financial.cashflow', ['start_date' => $startDate, 'end_date' => $endDate]) }}" target="_blank"
                   class="inline-flex items-center gap-2 px-4 py-3 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold border-r border-slate-800 transition-all">
                   <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                   Cetak Arus Kas
                </a>
                <a href="{{ route('owner.financial.cashflow.export', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
                   class="inline-flex items-center justify-center px-3 bg-slate-700 hover:bg-slate-600 text-white transition-all" title="Unduh Excel">
                   <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="stroke-width: 2.5px;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </a>
            </div>
        </div>
    </div>

    {{-- Cash Flow Trend Chart --}}
    <div class="bg-white p-8 rounded-[2.5rem] border border-gray-200 shadow-sm">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
            <div>
                <h4 class="font-black text-gray-900 text-lg tracking-tight">📊 Grafik Tren Arus Kas</h4>
                <p class="text-xs text-gray-400 font-medium mt-1">Perbandingan tren Pemasukan (Inflow) vs Pengeluaran (Outflow) untuk periode aktif.</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-600 bg-emerald-50 px-3 py-1.5 rounded-xl border border-emerald-100">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Pemasukan
                </span>
                <span class="inline-flex items-center gap-1.5 text-xs font-bold text-rose-600 bg-rose-50 px-3 py-1.5 rounded-xl border border-rose-100">
                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Pengeluaran
                </span>
            </div>
        </div>
        <div class="relative w-full h-[320px]">
            <canvas id="cashFlowChart"></canvas>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Top Products --}}
        <div class="bg-white border border-gray-200 rounded-[2.5rem] shadow-sm overflow-hidden">
            <div class="px-8 py-5 border-b border-gray-100">
                <h4 class="font-black text-gray-900">🏆 Produk Terlaris</h4>
            </div>
            @if($topProducts->count() > 0)
            <div class="divide-y divide-gray-100">
                @foreach($topProducts as $index => $item)
                <div class="flex items-center justify-between px-8 py-4 hover:bg-gray-50 transition-colors">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl flex items-center justify-center text-xs font-black
                            {{ $index === 0 ? 'bg-amber-400 text-white' : ($index === 1 ? 'bg-gray-300 text-white' : ($index === 2 ? 'bg-orange-400 text-white' : 'bg-gray-100 text-gray-500')) }}">
                            {{ $index + 1 }}
                        </div>
                        <div>
                            <p class="text-sm font-bold text-gray-900">{{ $item->product?->name ?? 'Produk Dihapus' }}</p>
                            <p class="text-xs text-gray-400">{{ $item->product?->category?->name ?? '-' }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-black text-gray-900">{{ $item->total_sold }} terjual</p>
                        <p class="text-xs text-gray-400 font-medium">Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</p>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="py-16 text-center text-gray-400 text-sm font-medium">Belum ada data penjualan.</div>
            @endif
        </div>

        {{-- Transactions Table --}}
        <div class="bg-white border border-gray-200 rounded-[2.5rem] shadow-sm overflow-hidden">
            <div class="px-8 py-5 border-b border-gray-100">
                <h4 class="font-black text-gray-900">Transaksi Terakhir</h4>
            </div>
            @if($orders->count() > 0)
            <div class="divide-y divide-gray-100 max-h-96 overflow-y-auto no-scrollbar">
                @foreach($orders->take(20) as $order)
                <div class="flex items-center justify-between px-8 py-4 hover:bg-gray-50 transition-colors">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-black flex items-center justify-center text-white text-xs font-black">{{ $order->table_number }}</div>
                        <div>
                            <p class="text-sm font-bold text-gray-900">{{ $order->customer_name ?: 'Tanpa Nama' }}</p>
                            <p class="text-xs text-gray-400">{{ $order->created_at->format('d M, H:i') }}</p>
                        </div>
                    </div>
                    <p class="text-sm font-black text-gray-900">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                </div>
                @endforeach
            </div>
            @else
            <div class="py-16 text-center text-gray-400 text-sm font-medium">Tidak ada transaksi pada periode ini.</div>
            @endif
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('cashFlowChart').getContext('2d');
        
        const labels = {!! json_encode($chartLabels) !!};
        const incomeData = {!! json_encode($chartIncome) !!};
        const expenseData = {!! json_encode($chartExpense) !!};

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Pemasukan (+)',
                        data: incomeData,
                        borderColor: '#10b981', // emerald-500
                        backgroundColor: 'rgba(16, 185, 129, 0.01)',
                        borderWidth: 3,
                        pointBackgroundColor: '#10b981',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        tension: 0.3,
                        fill: true
                    },
                    {
                        label: 'Pengeluaran (-)',
                        data: expenseData,
                        borderColor: '#f43f5e', // rose-500
                        backgroundColor: 'rgba(244, 63, 94, 0.01)',
                        borderWidth: 3,
                        pointBackgroundColor: '#f43f5e',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        tension: 0.3,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        padding: 12,
                        cornerRadius: 12,
                        backgroundColor: '#0f172a',
                        titleFont: { family: 'Inter', size: 12, weight: 'bold' },
                        bodyFont: { family: 'Inter', size: 12 },
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.parsed.y !== null) {
                                    label += new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(context.parsed.y);
                                }
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: { family: 'Inter', size: 10, weight: '600' },
                            color: '#94a3b8'
                        }
                    },
                    y: {
                        grid: {
                            color: '#f1f5f9'
                        },
                        ticks: {
                            font: { family: 'Inter', size: 10, weight: '500' },
                            color: '#94a3b8',
                            callback: function(value) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID', { notation: 'compact' }).format(value);
                            }
                        }
                    }
                }
            }
        });
    });
</script>
@endsection

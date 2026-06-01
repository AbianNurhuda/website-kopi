<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Expense;
use Carbon\Carbon;

class FinancialPrintController extends Controller
{
    /**
     * Apply date filters to a query builder.
     */
    private function applyDateFilter($query, $dateColumn = 'created_at')
    {
        $startDate = request('start_date');
        $endDate   = request('end_date');

        if ($startDate) {
            $query->whereDate($dateColumn, '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate($dateColumn, '<=', $endDate);
        }

        return $query;
    }

    /**
     * Cetak Data Pengeluaran (Expenses)
     */
    public function expenses()
    {
        $query = Expense::query()->orderBy('expense_date', 'desc');
        $this->applyDateFilter($query, 'expense_date');

        $expenses = $query->get();
        $totalExpenses = $expenses->sum('amount');

        // Group by category
        $byCategory = $expenses->groupBy('category')->map(function ($items, $category) {
            return [
                'category' => $category,
                'count'    => $items->count(),
                'total'    => $items->sum('amount'),
            ];
        })->values();

        $startDate = request('start_date');
        $endDate   = request('end_date');
        $profile   = \App\Models\CafeProfile::first();

        return view('owner.prints.expenses', compact(
            'expenses', 'totalExpenses', 'byCategory', 'startDate', 'endDate', 'profile'
        ));
    }

    /**
     * Cetak Data Pemasukan (Income/Revenue from completed orders)
     */
    public function income()
    {
        $query = Order::where('status', 'completed')
                      ->with('items.product')
                      ->orderBy('created_at', 'desc');
        $this->applyDateFilter($query, 'created_at');

        $orders = $query->get();

        $totalRevenue  = $orders->sum('total_amount');
        $totalSubtotal = $orders->sum('subtotal');
        $totalTax      = $orders->sum('tax_amount');
        $totalOrders   = $orders->count();

        // Payment method breakdown
        $byPayment = $orders->groupBy('payment_method')->map(function ($items, $method) {
            return [
                'method' => $method ?: 'Lainnya',
                'count'  => $items->count(),
                'total'  => $items->sum('total_amount'),
            ];
        })->values();

        $startDate = request('start_date');
        $endDate   = request('end_date');
        $profile   = \App\Models\CafeProfile::first();

        return view('owner.prints.income', compact(
            'orders', 'totalRevenue', 'totalSubtotal', 'totalTax', 'totalOrders',
            'byPayment', 'startDate', 'endDate', 'profile'
        ));
    }

    /**
     * Cetak Data Pemasukan & Pengeluaran (Cashflow)
     */
    public function cashflow()
    {
        // Income
        $incomeQuery = Order::where('status', 'completed')->orderBy('created_at', 'desc');
        $this->applyDateFilter($incomeQuery, 'created_at');
        $orders = $incomeQuery->get();
        $totalIncome    = $orders->sum('total_amount');
        $totalSubtotal  = $orders->sum('subtotal');
        $totalTax       = $orders->sum('tax_amount');
        $totalOrders    = $orders->count();

        // Expenses
        $expenseQuery = Expense::query()->orderBy('expense_date', 'desc');
        $this->applyDateFilter($expenseQuery, 'expense_date');
        $expenses = $expenseQuery->get();
        $totalExpenses = $expenses->sum('amount');

        // Net
        $netCashflow = $totalIncome - $totalExpenses;

        // Category breakdown
        $expenseByCategory = $expenses->groupBy('category')->map(function ($items, $category) {
            return [
                'category' => $category,
                'count'    => $items->count(),
                'total'    => $items->sum('amount'),
            ];
        })->values();

        // Daily summary for the period
        $dailyIncome = $orders->groupBy(function ($order) {
            return $order->created_at->format('Y-m-d');
        })->map(function ($items, $date) {
            return [
                'date'  => $date,
                'total' => $items->sum('total_amount'),
                'count' => $items->count(),
            ];
        });

        $dailyExpense = $expenses->groupBy('expense_date')->map(function ($items, $date) {
            return [
                'date'  => $date,
                'total' => $items->sum('amount'),
                'count' => $items->count(),
            ];
        });

        $startDate = request('start_date');
        $endDate   = request('end_date');
        $profile   = \App\Models\CafeProfile::first();

        return view('owner.prints.cashflow', compact(
            'orders', 'totalIncome', 'totalSubtotal', 'totalTax', 'totalOrders',
            'expenses', 'totalExpenses', 'netCashflow',
            'expenseByCategory', 'dailyIncome', 'dailyExpense',
            'startDate', 'endDate', 'profile'
        ));
    }

    /**
     * Export Expenses to Excel-compatible CSV.
     */
    public function exportExpenses()
    {
        $query = Expense::query()->orderBy('expense_date', 'desc');
        $this->applyDateFilter($query, 'expense_date');
        $expenses = $query->get();

        $filename = "Laporan_Pengeluaran_" . now()->format('Ymd_His') . ".csv";

        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['No', 'Tanggal', 'Kategori', 'Catatan', 'Nominal (Rp)'];

        $callback = function() use($expenses, $columns) {
            $file = fopen('php://output', 'w');
            // Add UTF-8 BOM + Excel separator indicator for direct native opening
            fputs($file, "\xEF\xBB\xBF");
            fputs($file, "sep=;\n");
            fputcsv($file, $columns, ';');

            foreach ($expenses as $i => $expense) {
                fputcsv($file, [
                    $i + 1,
                    Carbon::parse($expense->expense_date)->format('Y-m-d'),
                    $expense->category,
                    $expense->note ?: '-',
                    $expense->amount
                ], ';');
            }

            // Total row
            fputcsv($file, ['', '', '', 'TOTAL', $expenses->sum('amount')], ';');

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export Income to Excel-compatible CSV.
     */
    public function exportIncome()
    {
        $query = Order::where('status', 'completed')
                      ->orderBy('created_at', 'desc');
        $this->applyDateFilter($query, 'created_at');
        $orders = $query->get();

        $filename = "Laporan_Pemasukan_" . now()->format('Ymd_His') . ".csv";

        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['No', 'Tanggal & Waktu', 'Customer', 'Meja', 'Metode Pembayaran', 'Subtotal (Rp)', 'Pajak (Rp)', 'Total (Rp)'];

        $callback = function() use($orders, $columns) {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF");
            fputs($file, "sep=;\n");
            fputcsv($file, $columns, ';');

            foreach ($orders as $i => $order) {
                fputcsv($file, [
                    $i + 1,
                    $order->created_at->format('Y-m-d H:i:s'),
                    $order->customer_name ?: 'Tanpa Nama',
                    $order->table_number,
                    ucfirst($order->payment_method ?? '-'),
                    $order->subtotal,
                    $order->tax_amount,
                    $order->total_amount
                ], ';');
            }

            // Total row
            fputcsv($file, [
                '', '', '', '', 'TOTAL',
                $orders->sum('subtotal'),
                $orders->sum('tax_amount'),
                $orders->sum('total_amount')
            ], ';');

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export Cashflow to Excel-compatible CSV.
     */
    public function exportCashflow()
    {
        // Fetch Income
        $incomeQuery = Order::where('status', 'completed')->orderBy('created_at', 'desc');
        $this->applyDateFilter($incomeQuery, 'created_at');
        $orders = $incomeQuery->get();

        // Fetch Expenses
        $expenseQuery = Expense::query()->orderBy('expense_date', 'desc');
        $this->applyDateFilter($expenseQuery, 'expense_date');
        $expenses = $expenseQuery->get();

        // Combine into a single timeline
        $timeline = collect();

        foreach ($orders as $order) {
            $timeline->push([
                'date'     => $order->created_at,
                'type'     => 'Pemasukan',
                'category' => 'Penjualan Produk',
                'note'     => ($order->customer_name ? 'Customer: ' . $order->customer_name : 'Tanpa Nama') . ' (Meja ' . $order->table_number . ')',
                'inflow'   => $order->total_amount,
                'outflow'  => 0,
            ]);
        }

        foreach ($expenses as $expense) {
            $timeline->push([
                'date'     => Carbon::parse($expense->expense_date),
                'type'     => 'Pengeluaran',
                'category' => $expense->category,
                'note'     => $expense->note ?: '-',
                'inflow'   => 0,
                'outflow'  => $expense->amount,
            ]);
        }

        // Sort chronological
        $timeline = $timeline->sortByDesc('date');

        $filename = "Laporan_Arus_Kas_" . now()->format('Ymd_His') . ".csv";

        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['Tanggal', 'Tipe', 'Kategori', 'Catatan / Deskripsi', 'Pemasukan (+) (Rp)', 'Pengeluaran (-) (Rp)', 'Arus Kas Bersih (Rp)'];

        $callback = function() use($timeline, $columns) {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF");
            fputs($file, "sep=;\n");
            fputcsv($file, $columns, ';');

            $totalInflow = 0;
            $totalOutflow = 0;

            foreach ($timeline as $row) {
                $net = $row['inflow'] - $row['outflow'];
                fputcsv($file, [
                    $row['date']->format('Y-m-d H:i'),
                    $row['type'],
                    $row['category'],
                    $row['note'],
                    $row['inflow'] ?: 0,
                    $row['outflow'] ?: 0,
                    $net
                ], ';');

                $totalInflow += $row['inflow'];
                $totalOutflow += $row['outflow'];
            }

            // Total row
            fputcsv($file, [
                'TOTAL', '', '', '',
                $totalInflow,
                $totalOutflow,
                $totalInflow - $totalOutflow
            ], ';');

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}

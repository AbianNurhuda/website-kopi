<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index()
    {
        $period = request('period', 'monthly');

        $query = Order::where('status', 'completed');

        $startDate = null;
        $endDate   = null;

        if ($period === 'daily') {
            $query->whereDate('created_at', today());
            $startDate = today()->toDateString();
            $endDate   = today()->toDateString();
        } elseif ($period === 'weekly') {
            $query->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
            $startDate = Carbon::now()->startOfWeek()->toDateString();
            $endDate   = Carbon::now()->endOfWeek()->toDateString();
        } elseif ($period === 'monthly') {
            $query->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year);
            $startDate = Carbon::now()->startOfMonth()->toDateString();
            $endDate   = Carbon::now()->endOfMonth()->toDateString();
        } elseif ($period === 'yearly') {
            $query->whereYear('created_at', now()->year);
            $startDate = Carbon::now()->startOfYear()->toDateString();
            $endDate   = Carbon::now()->endOfYear()->toDateString();
        }

        $orders       = $query->with('items.product')->latest()->get();
        $totalRevenue = $orders->sum('total_amount'); // Gross (including tax)
        $totalSubtotal= $orders->sum('subtotal');
        $totalTax     = $orders->sum('tax_amount');
        $totalOrders  = $orders->count();

        // Calculate COGS
        $totalCOGS = 0;
        foreach ($orders as $order) {
            foreach ($order->items as $item) {
                if ($item->product) {
                    $totalCOGS += ($item->product->cost_price ?? 0) * $item->quantity;
                }
            }
        }

        $grossProfit = $totalSubtotal - $totalCOGS;

        // Query Expenses
        $expenseQuery = \App\Models\Expense::query();
        if ($period === 'daily') {
            $expenseQuery->whereDate('expense_date', today());
        } elseif ($period === 'weekly') {
            $expenseQuery->whereBetween('expense_date', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
        } elseif ($period === 'monthly') {
            $expenseQuery->whereMonth('expense_date', now()->month)->whereYear('expense_date', now()->year);
        } elseif ($period === 'yearly') {
            $expenseQuery->whereYear('expense_date', now()->year);
        }
        $expenses = $expenseQuery->get();
        $totalExpenses = $expenses->sum('amount');
        
        $netProfit = $grossProfit - $totalExpenses;

        // Best-selling products
        $topProducts = OrderItem::whereHas('order', function ($q) use ($period) {
            $q->where('status', 'completed');
            if ($period === 'daily')   $q->whereDate('created_at', today());
            if ($period === 'weekly')  $q->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
            if ($period === 'monthly') $q->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year);
            if ($period === 'yearly')  $q->whereYear('created_at', now()->year);
        })
        ->with('product.category')
        ->selectRaw('product_id, SUM(quantity) as total_sold, SUM(price * quantity) as total_revenue')
        ->groupBy('product_id')
        ->orderByDesc('total_sold')
        ->take(10)
        ->get();

        // Prepare chart data structure
        $chartLabels = [];
        $chartIncome = [];
        $chartExpense = [];

        if ($period === 'daily') {
            for ($h = 8; $h <= 22; $h++) {
                $hourStr = str_pad($h, 2, '0', STR_PAD_LEFT) . ':00';
                $chartLabels[] = $hourStr;
                $chartIncome[$hourStr] = 0;
                $chartExpense[$hourStr] = 0;
            }
            foreach ($orders as $order) {
                $hour = $order->created_at->format('H') . ':00';
                if (isset($chartIncome[$hour])) {
                    $chartIncome[$hour] += $order->total_amount;
                }
            }
            if ($expenses->count() > 0) {
                // Place daily expenses in afternoon slot (17:00)
                $chartExpense['17:00'] = $expenses->sum('amount');
            }
            $chartIncome = array_values($chartIncome);
            $chartExpense = array_values($chartExpense);
        } elseif ($period === 'weekly') {
            $days = [
                'Monday'    => 'Senin',
                'Tuesday'   => 'Selasa',
                'Wednesday' => 'Rabu',
                'Thursday'  => 'Kamis',
                'Friday'    => 'Jumat',
                'Saturday'  => 'Sabtu',
                'Sunday'    => 'Minggu'
            ];
            $chartLabels = array_values($days);
            $incomeMap = array_fill_keys($chartLabels, 0);
            $expenseMap = array_fill_keys($chartLabels, 0);

            foreach ($orders as $order) {
                $dayName = $order->created_at->format('l');
                $indonesianDay = $days[$dayName] ?? $dayName;
                if (isset($incomeMap[$indonesianDay])) {
                    $incomeMap[$indonesianDay] += $order->total_amount;
                }
            }
            foreach ($expenses as $expense) {
                $dayName = Carbon::parse($expense->expense_date)->format('l');
                $indonesianDay = $days[$dayName] ?? $dayName;
                if (isset($expenseMap[$indonesianDay])) {
                    $expenseMap[$indonesianDay] += $expense->amount;
                }
            }
            $chartIncome = array_values($incomeMap);
            $chartExpense = array_values($expenseMap);
        } elseif ($period === 'monthly') {
            $daysInMonth = now()->daysInMonth;
            $incomeMap = [];
            $expenseMap = [];
            for ($d = 1; $d <= $daysInMonth; $d++) {
                $dayStr = str_pad($d, 2, '0', STR_PAD_LEFT);
                $chartLabels[] = $dayStr;
                $incomeMap[$dayStr] = 0;
                $expenseMap[$dayStr] = 0;
            }
            foreach ($orders as $order) {
                $day = $order->created_at->format('d');
                if (isset($incomeMap[$day])) {
                    $incomeMap[$day] += $order->total_amount;
                }
            }
            foreach ($expenses as $expense) {
                $day = Carbon::parse($expense->expense_date)->format('d');
                if (isset($expenseMap[$day])) {
                    $expenseMap[$day] += $expense->amount;
                }
            }
            $chartIncome = array_values($incomeMap);
            $chartExpense = array_values($expenseMap);
        } elseif ($period === 'yearly') {
            $months = [
                '01' => 'Jan', '02' => 'Feb', '03' => 'Mar', '04' => 'Apr',
                '05' => 'Mei', '06' => 'Jun', '07' => 'Jul', '08' => 'Agt',
                '09' => 'Sep', '10' => 'Okt', '11' => 'Nov', '12' => 'Des'
            ];
            $chartLabels = array_values($months);
            $incomeMap = array_fill_keys($chartLabels, 0);
            $expenseMap = array_fill_keys($chartLabels, 0);

            foreach ($orders as $order) {
                $m = $order->created_at->format('m');
                $monthName = $months[$m] ?? $m;
                if (isset($incomeMap[$monthName])) {
                    $incomeMap[$monthName] += $order->total_amount;
                }
            }
            foreach ($expenses as $expense) {
                $m = Carbon::parse($expense->expense_date)->format('m');
                $monthName = $months[$m] ?? $m;
                if (isset($expenseMap[$monthName])) {
                    $expenseMap[$monthName] += $expense->amount;
                }
            }
            $chartIncome = array_values($incomeMap);
            $chartExpense = array_values($expenseMap);
        }

        return view('owner.reports.index', compact(
            'orders', 'totalRevenue', 'totalSubtotal', 'totalTax', 'totalCOGS', 
            'grossProfit', 'totalExpenses', 'netProfit', 'totalOrders', 'topProducts', 'period',
            'startDate', 'endDate', 'chartLabels', 'chartIncome', 'chartExpense'
        ));
    }
}

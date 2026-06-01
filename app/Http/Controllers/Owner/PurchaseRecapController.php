<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseRecapController extends Controller
{
    public function index(Request $request)
    {
        $supplierId = $request->query('supplier_id');
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        // Only received POs are considered completed purchases
        $query = PurchaseOrder::where('status', 'received')->with('supplier');

        if ($supplierId) {
            $query->where('supplier_id', $supplierId);
        }
        if ($startDate) {
            $query->whereDate('purchase_date', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('purchase_date', '<=', $endDate);
        }

        $purchases = $query->latest('purchase_date')->get();

        // Calculate statistics
        $totalSpending = $purchases->sum('total_amount');
        $totalPurchasesCount = $purchases->count();

        // Spending per supplier
        $supplierSpending = PurchaseOrder::where('status', 'received')
            ->select('supplier_id', DB::raw('SUM(total_amount) as total_spend'), DB::raw('COUNT(id) as order_count'))
            ->groupBy('supplier_id')
            ->with('supplier')
            ->orderByDesc('total_spend')
            ->get();

        // Top purchased items
        $topItems = PurchaseOrderItem::whereHas('purchaseOrder', function($q) use ($supplierId, $startDate, $endDate) {
                $q->where('status', 'received');
                if ($supplierId) $q->where('supplier_id', $supplierId);
                if ($startDate) $q->whereDate('purchase_date', '>=', $startDate);
                if ($endDate) $q->whereDate('purchase_date', '<=', $endDate);
            })
            ->select('item_name', 'unit', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(subtotal) as total_spend'))
            ->groupBy('item_name', 'unit')
            ->orderByDesc('total_spend')
            ->take(5)
            ->get();

        $suppliers = Supplier::orderBy('name')->get();

        return view('owner.purchase_recap.index', compact(
            'purchases', 'totalSpending', 'totalPurchasesCount', 
            'supplierSpending', 'topItems', 'suppliers', 
            'supplierId', 'startDate', 'endDate'
        ));
    }
}

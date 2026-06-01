<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\PurchaseOrder;
use Illuminate\Http\Request;

class PurchaseOrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        
        $query = PurchaseOrder::with('supplier')->latest();
        
        if ($status) {
            $query->where('status', $status);
        }
        
        $purchaseOrders = $query->get();
        return view('owner.purchase_orders.index', compact('purchaseOrders', 'status'));
    }

    public function show(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load(['supplier', 'items']);
        return view('owner.purchase_orders.show', compact('purchaseOrder'));
    }

    public function updateStatus(Request $request, PurchaseOrder $purchaseOrder)
    {
        $request->validate([
            'status' => 'required|in:pending,ordered,received,cancelled',
        ]);

        $updateData = ['status' => $request->status];

        // If status changed to received, set purchase_date to today
        if ($request->status === 'received') {
            $updateData['purchase_date'] = today();
        }

        $purchaseOrder->update($updateData);

        return back()->with('success', 'Status persetujuan pengadaan berhasil diperbarui.');
    }
}

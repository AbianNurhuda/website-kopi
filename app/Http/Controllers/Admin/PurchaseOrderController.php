<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
        return view('admin.purchase_orders.index', compact('purchaseOrders', 'status'));
    }

    public function create()
    {
        $suppliers = Supplier::orderBy('name')->get();
        return view('admin.purchase_orders.create', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'notes'       => 'nullable|string',
            'items'       => 'required|array|min:1',
            'items.*.item_name'  => 'required|string|max:255',
            'items.*.quantity'   => 'required|integer|min:1',
            'items.*.unit'       => 'required|string|max:50',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            // Generate PO Number: PO-YYYYMMDD-XXXX
            $datePrefix = 'PO-' . date('Ymd');
            $latestPo = PurchaseOrder::where('po_number', 'like', $datePrefix . '%')
                ->orderBy('po_number', 'desc')
                ->first();
            
            $nextNum = 1;
            if ($latestPo) {
                $lastNum = (int) substr($latestPo->po_number, -4);
                $nextNum = $lastNum + 1;
            }
            $poNumber = $datePrefix . '-' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);

            // Create PO
            $purchaseOrder = PurchaseOrder::create([
                'po_number'    => $poNumber,
                'supplier_id'  => $request->supplier_id,
                'status'       => 'pending',
                'total_amount' => 0,
                'notes'        => $request->notes,
            ]);

            $totalAmount = 0;
            foreach ($request->items as $item) {
                $subtotal = $item['quantity'] * $item['unit_price'];
                $totalAmount += $subtotal;

                $purchaseOrder->items()->create([
                    'item_name'  => $item['item_name'],
                    'quantity'   => $item['quantity'],
                    'unit'       => $item['unit'],
                    'unit_price' => $item['unit_price'],
                    'subtotal'   => $subtotal,
                ]);
            }

            $purchaseOrder->update(['total_amount' => $totalAmount]);
        });

        return redirect()->route('admin.purchase-orders.index')
            ->with('success', 'Purchase Order (PO) berhasil dibuat.');
    }

    public function show(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load(['supplier', 'items']);
        return view('admin.purchase_orders.show', compact('purchaseOrder'));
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

        return back()->with('success', 'Status pengadaan barang berhasil diperbarui.');
    }

    public function destroy(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->delete();
        return redirect()->route('admin.purchase-orders.index')
            ->with('success', 'Purchase Order berhasil dihapus.');
    }
}

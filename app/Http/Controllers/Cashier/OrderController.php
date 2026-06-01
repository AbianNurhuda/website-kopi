<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Order;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('items.product')
            ->whereIn('status', ['paid', 'processing', 'completed'])
            ->latest()
            ->get();
        return view('cashier.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('items.product');
        return response()->json($order);
    }

    public function updateStatus(\Illuminate\Http\Request $request, Order $order)
    {
        $request->validate(['status' => 'required|in:paid,processing,completed']);
        $order->update(['status' => $request->status]);
        return back()->with('success', 'Status pesanan diperbarui.');
    }

    public function create()
    {
        $categories = \App\Models\Category::with(['products' => function ($q) {
            $q->where('is_available', true);
        }])->get();

        return view('cashier.orders.create', compact('categories'));
    }

    public function store(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'table_number' => 'required|string|max:255',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'nullable|string|max:255',
            'payment_method' => 'required|string|in:Tunai,QRIS,Debit',
            'status' => 'required|string|in:paid,pending',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $subtotal = 0;
        $itemsData = [];

        foreach ($request->items as $item) {
            $product = \App\Models\Product::find($item['product_id']);
            if ($product) {
                $price = $product->promo_price ?? $product->price;
                $lineTotal = $price * $item['quantity'];
                $subtotal += $lineTotal;
                $itemsData[] = [
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $price,
                ];
            }
        }

        $tax_amount = $subtotal * 0.10; // Pajak PB1 10%
        $total = $subtotal + $tax_amount;

        $order = Order::create([
            'table_number' => $request->table_number,
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'subtotal' => $subtotal,
            'tax_amount' => $tax_amount,
            'total_amount' => $total,
            'payment_method' => $request->payment_method,
            'status' => $request->status,
        ]);

        foreach ($itemsData as $item) {
            $order->items()->create($item);
        }

        return redirect()->route('cashier.orders.index')->with('success', 'Pesanan manual kasir berhasil dibuat.');
    }
}

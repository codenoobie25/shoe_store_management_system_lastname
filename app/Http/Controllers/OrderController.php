<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ShoeProduct;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $orders = Order::with('user', 'orderItems.shoeProduct')->latest()->get();
        return view('Order_Pages', compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $products = ShoeProduct::all();
        return view('Order_Pages', compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.shoe_product_id' => 'required|exists:shoe_products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $order = Order::create([
            'user_id' => auth()->id(),
            'status' => 'pending',
            'total_price' => 0,
        ]);

        $totalPrice = 0;
        foreach ($validated['items'] as $item) {
            $product = ShoeProduct::findOrFail($item['shoe_product_id']);
            $unitPrice = $product->price;
            $lineTotal = $item['quantity'] * $unitPrice;
            OrderItem::create([
                'order_id' => $order->id,
                'shoe_product_id' => $item['shoe_product_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $unitPrice,
                'line_total' => $lineTotal,
            ]);
            $totalPrice += $lineTotal;
        }

        $order->update(['total_price' => $totalPrice]);

        return redirect()->route('orders.show', $order)->with('status', 'Order created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order): View
    {
        $order->load('orderItems.shoeProduct', 'payments');
        return view('Order_Pages', compact('order'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order): View
    {
        $products = ShoeProduct::all();
        $order->load('orderItems.shoeProduct');
        return view('Order_Pages', compact('order', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,paid,processing,shipped,delivered,cancelled',
        ]);

        $order->update($validated);

        return redirect()->route('orders.show', $order)->with('status', 'Order updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('orders.index')->with('status', 'Order deleted successfully.');
    }
}

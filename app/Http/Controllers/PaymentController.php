<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    /**
     * Display a listing of payments.
     */
    public function index(): View
    {
        $payments = Payment::with('order.user')->latest()->get();
        return view('Payment_Page', compact('payments'));
    }

    /**
     * Show the form for creating a new payment.
     */
    public function create(): View
    {
        $orders = Order::where('status', '!=', 'paid')->get();
        $payments = Payment::with('order.user')->latest()->get();
        return view('Payment_Page', compact('orders', 'payments'));
    }

    /**
     * Store a newly created payment.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'amount' => 'required|numeric|min:0.01',
            'status' => 'required|in:pending,paid,failed,partial',
            'payment_method' => 'required|string|max:50',
            'transaction_id' => 'nullable|string|max:100',
        ]);

        $payment = Payment::create($validated);

        $order = Order::find($validated['order_id']);
        if ($validated['status'] === 'paid') {
            $order->update(['status' => 'paid']);
        }

        return redirect()->route('payments.show', $payment)->with('status', 'Payment recorded successfully.');
    }

    /**
     * Display a specific payment.
     */
    public function show(Payment $payment): View
    {
        $payment->load('order.user', 'order.orderItems.shoeProduct');
        $payments = Payment::with('order.user')->latest()->get();
        return view('Payment_Page', compact('payment', 'payments'));
    }

    /**
     * Show the form for editing a payment.
     */
    public function edit(Payment $payment): View
    {
        $payment->load('order');
        $orders = Order::all();
        $payments = Payment::with('order.user')->latest()->get();
        return view('Payment_Page', compact('payment', 'orders', 'payments'));
    }

    /**
     * Update a payment record.
     */
    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,paid,failed,partial',
            'amount' => 'required|numeric|min:0.01',
        ]);

        $payment->update($validated);

        if ($validated['status'] === 'paid') {
            $payment->order->update(['status' => 'paid']);
        }

        return redirect()->route('payments.show', $payment)->with('status', 'Payment updated successfully.');
    }

    /**
     * Delete a payment record.
     */
    public function destroy(Payment $payment)
    {
        $payment->delete();
        return redirect()->route('payments.index')->with('status', 'Payment deleted successfully.');
    }
}

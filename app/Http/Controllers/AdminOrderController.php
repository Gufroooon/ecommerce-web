<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('user');

        if ($request->filled('status')) {
            $query->where('shipping_status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_email', 'like', "%{$search}%");
            });
        }

        $orders = $query->latest()->paginate(10);

        return view('admin.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with(['items.product', 'payment', 'user'])->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $request->validate([
            'shipping_status' => 'required|in:pending,processing,shipped,delivered',
            'payment_status' => 'required|in:pending,paid,failed,refunded',
            'tracking_number' => 'nullable|string|max:100',
        ]);

        $order->update([
            'shipping_status' => $request->shipping_status,
            'payment_status' => $request->payment_status,
            'tracking_number' => $request->tracking_number ?? $order->tracking_number,
        ]);

        if ($request->payment_status === 'paid' && !$order->payment) {
            Payment::create([
                'order_id' => $order->id,
                'payment_type' => 'Manual Admin Verification',
                'transaction_id' => 'MANUAL-' . strtoupper(\Illuminate\Support\Str::random(10)),
                'status' => 'settlement',
                'paid_at' => now(),
            ]);
        }

        return back()->with('success', 'Status pesanan ' . $order->order_number . ' berhasil diperbarui!');
    }
}

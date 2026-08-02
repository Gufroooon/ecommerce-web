<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentWebhookController extends Controller
{
    public function handleMidtrans(Request $request)
    {
        $payload = $request->all();
        Log::info('Midtrans Webhook Received:', $payload);

        $orderNumber = $payload['order_id'] ?? null;
        $transactionStatus = $payload['transaction_status'] ?? null;
        $paymentType = $payload['payment_type'] ?? 'midtrans';
        $transactionId = $payload['transaction_id'] ?? null;

        if (!$orderNumber) {
            return response()->json(['message' => 'Invalid order_id'], 400);
        }

        $order = Order::where('order_number', $orderNumber)->first();
        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        if ($transactionStatus === 'settlement' || $transactionStatus === 'capture') {
            $order->update(['payment_status' => 'paid', 'shipping_status' => 'processing']);
            
            Payment::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'payment_type' => $paymentType,
                    'transaction_id' => $transactionId,
                    'status' => $transactionStatus,
                    'response_payload' => $payload,
                    'paid_at' => now(),
                ]
            );
        } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
            $order->update(['payment_status' => 'failed']);
        }

        return response()->json(['message' => 'Notification processed successfully']);
    }

    // Instant Sandbox Mock Payment Trigger for User Demo Testing
    public function mockPayment(Request $request, $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();

        $paymentType = $request->get('type', 'QRIS (GoPay/ShopeePay)');
        
        $order->update([
            'payment_status' => 'paid',
            'shipping_status' => 'processing',
        ]);

        Payment::updateOrCreate(
            ['order_id' => $order->id],
            [
                'payment_type' => $paymentType,
                'transaction_id' => 'MID-MOCK-' . strtoupper(\Illuminate\Support\Str::random(12)),
                'status' => 'settlement',
                'paid_at' => now(),
            ]
        );

        return back()->with('success', 'Pembayaran berhasil disimulasikan! Status pesanan kini: PAID (Lunas).');
    }
}

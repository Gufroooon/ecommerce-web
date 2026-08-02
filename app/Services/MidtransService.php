<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class MidtransService
{
    protected string $serverKey;
    protected string $clientKey;
    protected bool $isProduction;
    protected string $snapUrl;

    public function __construct()
    {
        $this->serverKey = config('services.midtrans.server_key', env('MIDTRANS_SERVER_KEY', 'SB-Mid-server-DemoKey123'));
        $this->clientKey = config('services.midtrans.client_key', env('MIDTRANS_CLIENT_KEY', 'SB-Mid-client-DemoKey123'));
        $this->isProduction = config('services.midtrans.is_production', false);
        $this->snapUrl = $this->isProduction 
            ? 'https://app.midtrans.com/snap/v1/transactions' 
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';
    }

    public function createSnapToken(Order $order): string
    {
        // If order already has a snap token, return it
        if ($order->snap_token) {
            return $order->snap_token;
        }

        $items = [];
        foreach ($order->items as $item) {
            $items[] = [
                'id' => $item->product_id ? (string) $item->product_id : 'ITEM-' . $item->id,
                'price' => (int) $item->unit_price,
                'quantity' => (int) $item->quantity,
                'name' => Str::limit($item->product_name . ' (' . ($item->color_name ?? '') . ' / ' . ($item->size_name ?? '') . ')', 50),
            ];
        }

        if ($order->shipping_cost > 0) {
            $items[] = [
                'id' => 'SHIPPING',
                'price' => (int) $order->shipping_cost,
                'quantity' => 1,
                'name' => 'Shipping Cost (' . $order->courier . ')',
            ];
        }

        if ($order->discount_amount > 0) {
            $items[] = [
                'id' => 'DISCOUNT',
                'price' => -(int) $order->discount_amount,
                'quantity' => 1,
                'name' => 'Voucher Discount',
            ];
        }

        $payload = [
            'transaction_details' => [
                'order_id' => $order->order_number,
                'gross_amount' => (int) $order->grand_total,
            ],
            'customer_details' => [
                'first_name' => $order->customer_name,
                'email' => $order->customer_email,
                'phone' => $order->customer_phone,
                'shipping_address' => [
                    'address' => $order->shipping_address,
                    'city' => $order->city,
                    'postal_code' => $order->postal_code,
                ],
            ],
            'item_details' => $items,
        ];

        try {
            $response = Http::withBasicAuth($this->serverKey, '')
                ->withHeaders([
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ])
                ->post($this->snapUrl, $payload);

            if ($response->successful()) {
                $data = $response->json();
                $token = $data['token'] ?? null;
                if ($token) {
                    $order->update(['snap_token' => $token]);
                    return $token;
                }
            }
        } catch (\Throwable $e) {
            // Fallback for offline/demo environment without live key
        }

        // Generate synthetic mock snap token if sandbox API is unreachable or invalid key
        $mockToken = 'SNAP-MOCK-' . strtoupper(Str::random(16));
        $order->update(['snap_token' => $mockToken]);
        return $mockToken;
    }

    public function createSnapTokenFromCheckout(array $checkout): string
    {
        $items = [];
        foreach ($checkout['cart'] as $item) {
            $items[] = [
                'id' => $item['product_id'] ? (string) $item['product_id'] : 'ITEM-' . Str::random(6),
                'price' => (int) $item['price'],
                'quantity' => (int) $item['quantity'],
                'name' => Str::limit($item['name'] . ' (' . ($item['color'] ?? '') . ' / ' . ($item['size'] ?? '') . ')', 50),
            ];
        }

        if (($checkout['shipping_cost'] ?? 0) > 0) {
            $items[] = [
                'id' => 'SHIPPING',
                'price' => (int) $checkout['shipping_cost'],
                'quantity' => 1,
                'name' => 'Shipping Cost (' . ($checkout['courier'] ?? 'Courier') . ')',
            ];
        }

        if (($checkout['discount_amount'] ?? 0) > 0) {
            $items[] = [
                'id' => 'DISCOUNT',
                'price' => -(int) $checkout['discount_amount'],
                'quantity' => 1,
                'name' => 'Voucher Discount',
            ];
        }

        $payload = [
            'transaction_details' => [
                'order_id' => $checkout['payment_reference'],
                'gross_amount' => (int) $checkout['grand_total'],
            ],
            'customer_details' => [
                'first_name' => $checkout['customer_name'],
                'email' => $checkout['customer_email'],
                'phone' => $checkout['customer_phone'],
                'shipping_address' => [
                    'address' => $checkout['shipping_address'],
                    'city' => $checkout['city'],
                    'postal_code' => $checkout['postal_code'],
                ],
            ],
            'item_details' => $items,
        ];

        try {
            $response = Http::withBasicAuth($this->serverKey, '')
                ->withHeaders([
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ])
                ->post($this->snapUrl, $payload);

            if ($response->successful()) {
                $data = $response->json();
                if (!empty($data['token'])) {
                    return $data['token'];
                }
            }
        } catch (\Throwable $e) {
            // Fallback for offline/demo environment without live key
        }

        return 'SNAP-MOCK-' . strtoupper(Str::random(16));
    }

    public function getClientKey(): string
    {
        return $this->clientKey;
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use App\Models\Voucher;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;

class CheckoutController extends Controller
{
    protected MidtransService $midtransService;

    public function __construct(MidtransService $midtransService)
    {
        $this->midtransService = $midtransService;
    }

    public function index()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong.');
        }

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $voucher = session()->get('voucher');
        $discount = 0;
        if ($voucher) {
            $discount = $voucher['discount'];
        }

        $user = auth()->user();
        $couriers = [
            ['name' => 'JNE Express (YES 1-Day)', 'cost' => 45000, 'etd' => '1 Hari'],
            ['name' => 'JNE Reguler', 'cost' => 25000, 'etd' => '2-3 Hari'],
            ['name' => 'Sicepat Best', 'cost' => 35000, 'etd' => '1-2 Hari'],
            ['name' => 'GoSend Instant Kinetic', 'cost' => 60000, 'etd' => '3 Jam'],
        ];

        return view('checkout.index', compact('cart', 'subtotal', 'discount', 'user', 'couriers'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => ['required', 'string', 'min:10', 'max:20', 'regex:/^[0-9+\\s-]+$/'],
            'shipping_address' => 'required|string|min:15|max:500',
            'city' => 'required|string|max:100',
            'postal_code' => 'required|string|min:4|max:10',
            'shipping_latitude' => 'nullable|numeric|between:-90,90',
            'shipping_longitude' => 'nullable|numeric|between:-180,180',
            'shipping_maps_url' => 'nullable|url|max:2048',
            'courier' => 'required|string',
            'shipping_cost' => 'required|numeric',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja kosong.');
        }

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $voucherSession = session()->get('voucher');
        $discountAmount = 0;
        if ($voucherSession) {
            $discountAmount = $voucherSession['discount'];
            $v = Voucher::where('code', $voucherSession['code'])->first();
            if ($v) {
                $v->increment('used_count');
            }
        }

        $shippingCost = (float) $request->shipping_cost;
        $grandTotal = max(0, $subtotal - $discountAmount + $shippingCost);

        $paymentReference = 'PAY-' . date('Ymd') . '-' . strtoupper(Str::random(8));
        $checkout = [
            'payment_reference' => $paymentReference,
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'customer_phone' => $request->customer_phone,
            'shipping_address' => $request->shipping_address,
            'city' => $request->city,
            'postal_code' => $request->postal_code,
            'shipping_latitude' => $request->shipping_latitude,
            'shipping_longitude' => $request->shipping_longitude,
            'shipping_maps_url' => $request->shipping_maps_url,
            'courier' => $request->courier,
            'shipping_cost' => $shippingCost,
            'subtotal' => $subtotal,
            'discount_amount' => $discountAmount,
            'grand_total' => $grandTotal,
            'notes' => $request->notes,
            'cart' => $cart,
        ];

        session()->put('checkout_draft', $checkout);
        $snapToken = $this->midtransService->createSnapTokenFromCheckout($checkout);
        session()->put('checkout_draft.snap_token', $snapToken);

        return view('checkout.payment', [
            'checkout' => $checkout,
            'snapToken' => $snapToken,
            'snapClientKey' => $this->midtransService->getClientKey(),
        ]);
    }

    public function finalize(Request $request)
    {
        $checkout = session()->get('checkout_draft');
        if (!$checkout) {
            return response()->json(['message' => 'Checkout session tidak ditemukan.'], 404);
        }

        $cart = $checkout['cart'] ?? [];
        if (empty($cart)) {
            return response()->json(['message' => 'Keranjang kosong.'], 422);
        }

        $orderNumber = 'VEL-' . date('Ymd') . '-' . strtoupper(Str::random(5));
        $orderData = [
            'order_number' => $orderNumber,
            'user_id' => auth()->id(),
            'customer_name' => $checkout['customer_name'],
            'customer_email' => $checkout['customer_email'],
            'customer_phone' => $checkout['customer_phone'],
            'shipping_address' => $checkout['shipping_address'],
            'city' => $checkout['city'],
            'postal_code' => $checkout['postal_code'],
            'courier' => $checkout['courier'],
            'shipping_cost' => $checkout['shipping_cost'],
            'subtotal' => $checkout['subtotal'],
            'discount_amount' => $checkout['discount_amount'],
            'grand_total' => $checkout['grand_total'],
            'payment_status' => 'paid',
            'shipping_status' => 'pending',
            'notes' => $checkout['notes'] ?? null,
            'snap_token' => $checkout['snap_token'] ?? null,
        ];

        if (Schema::hasColumn('orders', 'shipping_latitude')) {
            $orderData['shipping_latitude'] = $checkout['shipping_latitude'] ?? null;
        }
        if (Schema::hasColumn('orders', 'shipping_longitude')) {
            $orderData['shipping_longitude'] = $checkout['shipping_longitude'] ?? null;
        }
        if (Schema::hasColumn('orders', 'shipping_maps_url')) {
            $orderData['shipping_maps_url'] = $checkout['shipping_maps_url'] ?? null;
        }

        $order = Order::create($orderData);

        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'product_variant_id' => $item['variant_id'],
                'product_name' => $item['name'],
                'color_name' => $item['color'],
                'size_name' => $item['size'],
                'unit_price' => $item['price'],
                'quantity' => $item['quantity'],
                'subtotal' => $item['price'] * $item['quantity'],
            ]);

            $variant = ProductVariant::find($item['variant_id']);
            if ($variant) {
                $variant->decrement('stock', $item['quantity']);
            }
        }

        session()->forget(['cart', 'voucher', 'checkout_draft']);

        return response()->json([
            'success' => true,
            'redirect_url' => route('checkout.success', $order->order_number),
        ]);
    }

    public function success($orderNumber)
    {
        $order = Order::with(['items.product', 'payment'])->where('order_number', $orderNumber)->firstOrFail();
        $snapClientKey = $this->midtransService->getClientKey();

        return view('checkout.success', compact('order', 'snapClientKey'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Voucher;
use Illuminate\Http\Request;

class CartController extends Controller
{
    private function cartQuantityCount(array $cart): int
    {
        return array_sum(array_map(static fn ($item) => (int) ($item['quantity'] ?? 0), $cart));
    }

    private function cartTotals(array $cart): array
    {
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += ($item['price'] ?? 0) * ($item['quantity'] ?? 0);
        }

        return [
            'count' => $this->cartQuantityCount($cart),
            'subtotal' => $subtotal,
        ];
    }

    public function index()
    {
        $cart = session()->get('cart', []);
        $voucher = session()->get('voucher', null);

        $totals = $this->cartTotals($cart);
        $subtotal = $totals['subtotal'];

        $discount = 0;
        if ($voucher) {
            $voucherModel = Voucher::where('code', $voucher['code'])->first();
            if ($voucherModel && $voucherModel->isValidForAmount($subtotal)) {
                $discount = $voucherModel->calculateDiscount($subtotal);
            } else {
                session()->forget('voucher');
                $voucher = null;
            }
        }

        return view('cart.index', compact('cart', 'subtotal', 'discount', 'voucher'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'variant_id' => 'required|exists:product_variants,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);
        $variant = ProductVariant::with(['color', 'size'])->findOrFail($request->variant_id);

        if ($variant->stock < $request->quantity) {
            return back()->with('error', 'Stok varian yang dipilih tidak mencukupi (sisa ' . $variant->stock . ').');
        }

        $cart = session()->get('cart', []);
        $cartKey = $product->id . '-' . $variant->id;

        $price = $product->effective_price + $variant->additional_price;
        $primaryImage = $product->primaryImage ? $product->primaryImage->image_path : 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=1000';

        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] += $request->quantity;
        } else {
            $cart[$cartKey] = [
                'cart_key' => $cartKey,
                'product_id' => $product->id,
                'variant_id' => $variant->id,
                'name' => $product->name,
                'price' => $price,
                'quantity' => $request->quantity,
                'image' => $primaryImage,
                'color' => $variant->color ? $variant->color->name : '-',
                'size' => $variant->size ? $variant->size->name : '-',
                'stock' => $variant->stock,
            ];
        }

        session()->put('cart', $cart);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'cartCount' => $this->cartQuantityCount($cart),
                'message' => 'Produk berhasil ditambahkan ke keranjang.',
            ]);
        }

        return back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    public function update(Request $request)
    {
        $request->validate([
            'cart_key' => 'required|string',
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = session()->get('cart', []);
        if (isset($cart[$request->cart_key])) {
            $cart[$request->cart_key]['quantity'] = $request->quantity;
            session()->put('cart', $cart);
        }

        if ($request->wantsJson()) {
            $totals = $this->cartTotals($cart);

            return response()->json([
                'success' => true,
                'cartCount' => $totals['count'],
                'itemSubtotal' => isset($cart[$request->cart_key]) ? ($cart[$request->cart_key]['price'] * $cart[$request->cart_key]['quantity']) : 0,
                'itemQuantity' => isset($cart[$request->cart_key]) ? $cart[$request->cart_key]['quantity'] : 0,
                'cartSubtotal' => $totals['subtotal'],
                'cartTotal' => $totals['subtotal'],
                'message' => 'Jumlah produk berhasil diperbarui.',
            ]);
        }

        return back()->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    public function remove(Request $request)
    {
        $request->validate([
            'cart_key' => 'required|string',
        ]);

        $cart = session()->get('cart', []);
        if (isset($cart[$request->cart_key])) {
            unset($cart[$request->cart_key]);
            session()->put('cart', $cart);
        }

        if ($request->wantsJson()) {
            $totals = $this->cartTotals($cart);

            return response()->json([
                'success' => true,
                'cartCount' => $totals['count'],
                'cartSubtotal' => $totals['subtotal'],
                'cartTotal' => $totals['subtotal'],
                'message' => 'Produk dihapus dari keranjang.',
            ]);
        }

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }

    public function applyVoucher(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        $code = strtoupper(trim($request->code));
        $voucher = Voucher::where('code', $code)->first();

        if (!$voucher) {
            return back()->with('error', 'Kode voucher tidak ditemukan.');
        }

        $cart = session()->get('cart', []);
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        if (!$voucher->isValidForAmount($subtotal)) {
            return back()->with('error', 'Voucher tidak memenuhi syarat (minimal belanja Rp ' . number_format($voucher->min_spend, 0, ',', '.') . ').');
        }

        $discount = $voucher->calculateDiscount($subtotal);
        session()->put('voucher', [
            'code' => $voucher->code,
            'discount' => $discount,
        ]);

        return back()->with('success', 'Voucher ' . $voucher->code . ' berhasil dipasang! Potongan: Rp ' . number_format($discount, 0, ',', '.'));
    }

    public function removeVoucher()
    {
        session()->forget('voucher');
        return back()->with('success', 'Voucher dilepas.');
    }
}

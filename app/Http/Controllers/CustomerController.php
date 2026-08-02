<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Wishlist;
use App\Models\Product;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        $orders = Order::with(['items'])->where('user_id', $user->id)->latest()->take(5)->get();
        $totalOrders = Order::where('user_id', $user->id)->count();
        $wishlistCount = Wishlist::where('user_id', $user->id)->count();

        return view('customer.dashboard', compact('user', 'orders', 'totalOrders', 'wishlistCount'));
    }

    public function orders()
    {
        $user = auth()->user();
        $orders = Order::with(['items'])->where('user_id', $user->id)->latest()->paginate(10);

        return view('customer.orders', compact('orders'));
    }

    public function orderDetail($orderNumber)
    {
        $order = Order::with(['items.product', 'payment'])
            ->where('order_number', $orderNumber)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return view('customer.order_detail', compact('order'));
    }

    public function wishlist()
    {
        $user = auth()->user();
        $wishlists = Wishlist::with(['product.primaryImage', 'product.category', 'product.brand'])
            ->where('user_id', $user->id)
            ->get();

        return view('customer.wishlist', compact('wishlists'));
    }

    public function toggleWishlist(Request $request)
    {
        $request->validate(['product_id' => 'required|exists:products,id']);

        $user = auth()->user();
        if (!$user) {
            return back()->with('error', 'Silakan login terlebih dahulu untuk menambah ke wishlist.');
        }

        $exists = Wishlist::where('user_id', $user->id)->where('product_id', $request->product_id)->first();
        if ($exists) {
            $exists->delete();
            $message = 'Produk dihapus dari wishlist.';
            $added = false;
        } else {
            Wishlist::create(['user_id' => $user->id, 'product_id' => $request->product_id]);
            $message = 'Produk ditambahkan ke wishlist!';
            $added = true;
        }

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'added' => $added, 'message' => $message]);
        }

        return back()->with('success', $message);
    }

    public function profile()
    {
        $user = auth()->user();

        return view('customer.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'phone' => ['required', 'string', 'min:10', 'max:20', 'regex:/^[0-9+\s-]+$/'],
            'address' => 'required|string|min:15|max:500',
            'city' => 'required|string|max:100',
            'postal_code' => 'required|string|min:4|max:10',
        ]);

        $user->update([
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            'postal_code' => $request->postal_code,
        ]);

        return back()->with('success', 'Profil alamat berhasil diperbarui.');
    }
}

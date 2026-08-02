<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalRevenue = Order::where('payment_status', 'paid')->sum('grand_total');
        $totalOrders = Order::count();
        $paidOrdersCount = Order::where('payment_status', 'paid')->count();
        $totalCustomers = User::where('role', 'customer')->count();
        $totalProducts = Product::count();
        $lowStockVariants = ProductVariant::with(['product', 'color', 'size'])->where('stock', '<=', 5)->get();

        $recentOrders = Order::with('items')->latest()->take(6)->get();

        // Revenue monthly data for chart
        $driver = DB::connection()->getDriverName();
        $monthExpression = $driver === 'sqlite'
            ? "strftime('%Y-%m', created_at)"
            : "DATE_FORMAT(created_at, '%Y-%m')";

        $revenueData = Order::select(
            DB::raw("{$monthExpression} as month"),
            DB::raw("SUM(grand_total) as total")
        )
        ->where('payment_status', 'paid')
        ->groupBy('month')
        ->orderBy('month', 'asc')
        ->take(6)
        ->get();

        return view('admin.dashboard', compact(
            'totalRevenue', 
            'totalOrders', 
            'paidOrdersCount', 
            'totalCustomers', 
            'totalProducts', 
            'lowStockVariants', 
            'recentOrders',
            'revenueData'
        ));
    }

    public function users()
    {
        $users = User::latest()->paginate(15);

        return view('admin.users', compact('users'));
    }

    public function createUser()
    {
        $roles = ['admin', 'staff', 'customer'];

        return view('admin.users-create', compact('roles'));
    }

    public function storeUser(Request $request): RedirectResponse
    {
        if (!auth()->user()?->isAdmin()) {
            abort(403, 'Hanya admin yang dapat membuat akun.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'role' => ['required', Rule::in(['admin', 'staff', 'customer'])],
            'phone' => ['nullable', 'string', 'min:10', 'max:20', 'regex:/^[0-9+\s-]+$/'],
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:10',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'city' => $validated['city'] ?? null,
            'postal_code' => $validated['postal_code'] ?? null,
        ]);

        return redirect()->route('admin.users')->with('success', 'Akun baru berhasil dibuat.');
    }

    public function destroyUser(User $user): RedirectResponse
    {
        if (!auth()->user()?->isAdmin()) {
            abort(403, 'Hanya admin yang dapat menghapus akun.');
        }

        if (auth()->id() === $user->id) {
            return back()->with('error', 'Akun sendiri tidak bisa dihapus.');
        }

        if ($user->isAdmin()) {
            return back()->with('error', 'Akun admin tidak bisa dihapus dari sini.');
        }

        $user->delete();

        return back()->with('success', 'Akun berhasil dihapus.');
    }
}

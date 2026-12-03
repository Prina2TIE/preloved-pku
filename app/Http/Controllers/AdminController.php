<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'stats' => [
                'Pengguna' => User::where('is_admin', false)->count(),
                'Barang tayang' => Product::where('status', 'available')->count(),
                'Barang terjual' => Product::where('status', 'sold')->count(),
                'Pesanan aktif' => Order::whereIn('status', ['pending_payment', 'waiting_confirmation', 'confirmed'])->count(),
                'Nilai transaksi' => 'Rp'.number_format(Order::where('status', 'completed')->sum('price'), 0, ',', '.'),
            ],
            'byKecamatan' => Product::where('status', 'available')->selectRaw('kecamatan, count(*) as total')
                ->groupBy('kecamatan')->orderByDesc('total')->get(),
            'recent' => Order::with(['product', 'buyer', 'seller'])->latest()->take(8)->get(),
        ]);
    }

    public function users(Request $request)
    {
        $users = User::where('is_admin', false)
            ->when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('name', 'like', "%$v%")->orWhere('email', 'like', "%$v%")))
            ->withCount('products')->latest()->paginate(20)->withQueryString();
        return view('admin.users', compact('users'));
    }

    public function toggleBan(User $user)
    {
        abort_if($user->is_admin, 403);
        $user->update(['is_banned' => ! $user->is_banned]);
        return back()->with('success', $user->is_banned ? 'Pengguna diblokir.' : 'Blokir dibuka.');
    }

    public function products(Request $request)
    {
        $products = Product::with(['seller', 'category'])
            ->when($request->q, fn ($q, $v) => $q->where('title', 'like', "%$v%"))
            ->latest()->paginate(20)->withQueryString();
        return view('admin.products', compact('products'));
    }

    public function takedown(Product $product)
    {
        abort_unless(in_array($product->status, ['available', 'hidden']), 403, 'Barang sedang dalam transaksi.');
        $product->update(['status' => $product->status === 'hidden' ? 'available' : 'hidden']);
        return back()->with('success', 'Status barang diperbarui.');
    }

    public function orders()
    {
        $orders = Order::with(['product', 'buyer', 'seller'])->latest()->paginate(20);
        return view('admin.orders', compact('orders'));
    }
}

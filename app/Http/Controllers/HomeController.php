<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        Order::releaseExpired();

        return view('home', [
            'categories' => Category::withCount(['products' => fn ($q) => $q->listed()])->get(),
            'latest' => Product::listed()->with(['images', 'category', 'seller'])->latest()->take(12)->get(),
            'cheap' => Product::listed()->with('images')->where('price', '<=', 50000)->inRandomOrder()->take(4)->get(),
            'brands' => Product::listed()->whereNotNull('brand')->distinct()->orderBy('brand')->pluck('brand'),
            'totalActive' => Product::where('status', 'available')->count(),
        ]);
    }
}

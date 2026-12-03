<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        return view('products.wishlist', [
            'products' => $request->user()->wishlist()->with('images')->latest('wishlists.created_at')->get(),
        ]);
    }

    public function toggle(Request $request, Product $product)
    {
        $request->user()->wishlist()->toggle($product->id);
        return back();
    }
}

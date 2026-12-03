<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Conversation;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductImage;
use App\Support\Pekanbaru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        Order::releaseExpired();

        $products = Product::listed()->with(['images', 'category'])
            ->filter($request->only(['q', 'category', 'kecamatan', 'condition', 'brand', 'min', 'max', 'nego']))
            ->sortBy($request->get('sort'))
            ->paginate(12)->withQueryString();

        return view('products.index', [
            'products' => $products,
            'categories' => Category::all(),
            'kecamatan' => Pekanbaru::kecamatan(),
            'conditions' => Product::CONDITIONS,
            'brands' => Product::listed()->whereNotNull('brand')->distinct()->orderBy('brand')->pluck('brand'),
        ]);
    }

    public function show(Request $request, Product $product)
    {
        Order::releaseExpired();
        abort_if($product->status === 'hidden' && $request->user()?->id !== $product->user_id && ! $request->user()?->is_admin, 404);

        if (! session()->has("viewed.$product->id")) {
            $product->increment('views');
            session(["viewed.$product->id" => true]);
        }

        $product->load(['images', 'category', 'seller']);
        $user = $request->user();
        $conversation = $user ? Conversation::where(['product_id' => $product->id, 'buyer_id' => $user->id])->first() : null;

        return view('products.show', [
            'product' => $product,
            'conversation' => $conversation,
            'wished' => $user ? $user->wishlist()->where('product_id', $product->id)->exists() : false,
            'similar' => Product::listed()->with('images')->where('category_id', $product->category_id)
                ->where('id', '!=', $product->id)->latest()->take(4)->get(),
            'sellerCount' => $product->seller->products()->where('status', 'available')->count(),
        ]);
    }

    public function mine(Request $request)
    {
        $user = $request->user();
        return view('account.lapak', [
            'products' => $user->products()->with(['images', 'category'])->latest()->get(),
            'sold' => $user->sales()->where('status', 'completed')->sum('price'),
            'pendingOrders' => $user->sales()->whereIn('status', ['waiting_confirmation', 'pending_payment'])->count(),
        ]);
    }

    public function create()
    {
        return view('products.form', $this->formData(new Product(['negotiable' => true, 'condition' => 'baik'])));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, true);

        $product = $request->user()->products()->create(collect($data)->except('images')->all() + ['status' => 'available']);
        $this->saveImages($product, $request);

        return redirect()->route('products.show', $product)->with('success', 'Barang berhasil dipasang di etalase.');
    }

    public function edit(Product $product)
    {
        $this->authorizeOwner($product);
        return view('products.form', $this->formData($product->load('images')));
    }

    public function update(Request $request, Product $product)
    {
        $this->authorizeOwner($product);
        abort_unless(in_array($product->status, ['available', 'hidden']), 403, 'Barang sedang dipesan / sudah terjual.');

        $data = $this->validated($request, false, $product);

        // hitung sisa foto setelah penghapusan + unggahan baru (min 1, maks 5)
        $remove = $product->images()->whereIn('id', $request->input('remove_images', []))->get();
        $remaining = $product->images()->count() - $remove->count() + count($request->file('images', []));
        if ($remaining < 1 || $remaining > 5) {
            return back()->withErrors(['images' => 'Jumlah foto harus 1 sampai 5.'])->withInput();
        }

        $product->update(collect($data)->except(['images', 'remove_images'])->all());
        foreach ($remove as $img) {
            $this->deleteFile($img->path);
            $img->delete();
        }
        $this->saveImages($product, $request);

        return redirect()->route('products.show', $product)->with('success', 'Barang diperbarui.');
    }

    public function toggleHidden(Product $product)
    {
        $this->authorizeOwner($product);
        abort_unless(in_array($product->status, ['available', 'hidden']), 403);
        $product->update(['status' => $product->status === 'hidden' ? 'available' : 'hidden']);
        return back()->with('success', $product->status === 'hidden' ? 'Barang disembunyikan.' : 'Barang ditayangkan kembali.');
    }

    public function destroy(Product $product)
    {
        $this->authorizeOwner($product);
        if ($product->orders()->exists()) {
            return back()->with('error', 'Barang sudah punya riwayat pesanan, tidak bisa dihapus. Sembunyikan saja.');
        }
        foreach ($product->images as $img) {
            $this->deleteFile($img->path);
        }
        $product->delete();
        return redirect()->route('lapak')->with('success', 'Barang dihapus.');
    }

    // ---------- helpers ----------
    private function authorizeOwner(Product $product): void
    {
        abort_unless(auth()->id() === $product->user_id, 403);
    }

    private function formData(Product $product): array
    {
        return [
            'product' => $product,
            'categories' => Category::all(),
            'kecamatan' => Pekanbaru::kecamatan(),
            'meetingPoints' => Pekanbaru::meetingPoints(),
            'conditions' => Product::CONDITIONS,
        ];
    }

    private function validated(Request $request, bool $creating, ?Product $product = null): array
    {
        $existing = $product ? $product->images()->count() : 0;

        return $request->validate([
            'title' => 'required|string|max:120',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string|max:3000',
            'price' => 'required|integer|min:1000|max:50000000',
            'negotiable' => 'nullable|boolean',
            'condition' => ['required', Rule::in(array_keys(Product::CONDITIONS))],
            'size' => 'nullable|string|max:30',
            'brand' => 'nullable|string|max:60',
            'kecamatan' => ['required', Rule::in(Pekanbaru::kecamatan())],
            'meeting_point' => ['nullable', Rule::in(Pekanbaru::meetingPointList())],
            'images' => [$creating || $existing === 0 ? 'required' : 'nullable', 'array', 'max:5'],
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:3072',
            'remove_images' => 'nullable|array',
        ], [
            'kecamatan.in' => 'Lokasi harus berada di Kota Pekanbaru.',
            'images.required' => 'Minimal unggah 1 foto barang.',
            'images.max' => 'Maksimal 5 foto.',
            'images.*.max' => 'Ukuran tiap foto maksimal 3 MB.',
        ]) + ['negotiable' => $request->boolean('negotiable')];
    }

    private function saveImages(Product $product, Request $request): void
    {
        $pos = (int) $product->images()->max('position') + 1;
        foreach ($request->file('images', []) as $file) {
            $product->images()->create(['path' => $file->store('products', 'public'), 'position' => $pos++]);
        }
    }

    private function deleteFile(string $path): void
    {
        if (! str_starts_with($path, 'images/')) {
            Storage::disk('public')->delete($path);
        }
    }
}

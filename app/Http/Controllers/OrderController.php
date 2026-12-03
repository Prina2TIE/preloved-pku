<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Support\Pekanbaru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        Order::releaseExpired();
        $tab = $request->get('tab') === 'jual' ? 'jual' : 'beli';
        $user = $request->user();

        $orders = ($tab === 'jual' ? $user->sales() : $user->purchases())
            ->with(['product.images', 'buyer', 'seller'])->latest()->get();

        return view('orders.index', compact('orders', 'tab'));
    }

    public function show(Request $request, Order $order)
    {
        $this->authorizeParty($request, $order);
        $order->load(['product.images', 'buyer', 'seller', 'review']);

        return view('orders.show', [
            'order' => $order,
            'isBuyer' => $request->user()->id === $order->buyer_id,
            'conversation' => Conversation::where(['product_id' => $order->product_id, 'buyer_id' => $order->buyer_id])->first(),
        ]);
    }

    public function checkout(Request $request, Product $product)
    {
        Order::releaseExpired();
        $product->refresh()->load(['images', 'seller']);
        $this->guardBuyable($request, $product);

        $conversation = Conversation::where(['product_id' => $product->id, 'buyer_id' => $request->user()->id])->first();
        $price = $conversation?->agreed_price ?: $product->price;

        return view('orders.checkout', [
            'product' => $product,
            'price' => $price,
            'negotiated' => $price < $product->price,
            'meetingPoints' => Pekanbaru::meetingPoints(),
            'hasQris' => (bool) $product->seller->qris_path,
        ]);
    }

    public function store(Request $request, Product $product)
    {
        $data = $request->validate([
            'payment_method' => ['required', Rule::in(['qris', 'cod'])],
            'meeting_point' => ['nullable', 'required_if:payment_method,cod', Rule::in(Pekanbaru::meetingPointList())],
            'note' => 'nullable|string|max:300',
        ], ['meeting_point.required_if' => 'Pilih titik temu untuk COD.', 'meeting_point.in' => 'Titik temu harus di Kota Pekanbaru.']);

        $order = DB::transaction(function () use ($request, $product, $data) {
            // kunci baris barang supaya 2 pembeli tidak bisa memesan barang 1-stok yang sama
            $p = Product::with('seller')->lockForUpdate()->findOrFail($product->id);
            $this->guardBuyable($request, $p);

            if ($data['payment_method'] === 'qris' && ! $p->seller->qris_path) {
                abort(422, 'Penjual belum mengunggah QRIS. Pilih COD atau chat penjual.');
            }

            $conv = Conversation::where(['product_id' => $p->id, 'buyer_id' => $request->user()->id])->first();
            $isQris = $data['payment_method'] === 'qris';

            $order = Order::create([
                'code' => Order::makeCode(),
                'buyer_id' => $request->user()->id,
                'seller_id' => $p->user_id,
                'product_id' => $p->id,
                'price' => $conv?->agreed_price ?: $p->price,
                'payment_method' => $data['payment_method'],
                'status' => $isQris ? 'pending_payment' : 'waiting_confirmation',
                'meeting_point' => $data['meeting_point'] ?? $p->meeting_point,
                'note' => $data['note'] ?? null,
                'expires_at' => now()->addHours($isQris ? 24 : 48),
            ]);

            $p->update(['status' => 'reserved']);
            $conv?->say("Pesanan {$order->code} dibuat (".strtoupper($order->payment_method).').', null, 'system');

            return $order;
        });

        return redirect()->route('orders.show', $order)->with('success', 'Pesanan dibuat. Barang ditahan untukmu.');
    }

    /** Pembeli unggah bukti bayar QRIS. */
    public function uploadProof(Request $request, Order $order)
    {
        abort_unless($request->user()->id === $order->buyer_id, 403);
        abort_unless($order->payment_method === 'qris' && $order->status === 'pending_payment', 403);

        $request->validate(['proof' => 'required|image|mimes:jpg,jpeg,png,webp|max:3072']);
        $order->update([
            'proof_path' => $request->file('proof')->store('proofs', 'public'),
            'status' => 'waiting_confirmation',
            'expires_at' => now()->addHours(48),
        ]);

        return back()->with('success', 'Bukti bayar terkirim. Menunggu konfirmasi penjual.');
    }

    /** Penjual mengonfirmasi (pembayaran QRIS diterima / setuju COD). */
    public function confirm(Request $request, Order $order)
    {
        abort_unless($request->user()->id === $order->seller_id, 403);
        abort_unless($order->status === 'waiting_confirmation', 403);

        $order->update(['status' => 'confirmed', 'expires_at' => null]);
        $this->notify($order, 'Penjual mengonfirmasi pesanan. Silakan atur waktu serah terima lewat chat.');

        return back()->with('success', 'Pesanan dikonfirmasi.');
    }

    /** Barang sudah diterima -> selesai (pembeli atau penjual). */
    public function complete(Request $request, Order $order)
    {
        $this->authorizeParty($request, $order);
        abort_unless($order->status === 'confirmed', 403);

        $order->complete();
        $this->notify($order, 'Transaksi selesai. Terima kasih!');

        return back()->with('success', 'Transaksi selesai.');
    }

    public function cancel(Request $request, Order $order)
    {
        $this->authorizeParty($request, $order);
        $isBuyer = $request->user()->id === $order->buyer_id;

        $allowed = $isBuyer
            ? in_array($order->status, ['pending_payment', 'waiting_confirmation'], true)
            : in_array($order->status, ['pending_payment', 'waiting_confirmation', 'confirmed'], true);
        abort_unless($allowed, 403, 'Pesanan tidak bisa dibatalkan pada tahap ini.');

        $order->cancel();
        $this->notify($order, 'Pesanan dibatalkan oleh '.($isBuyer ? 'pembeli' : 'penjual').'. Barang tayang kembali.');

        return back()->with('success', 'Pesanan dibatalkan.');
    }

    public function review(Request $request, Order $order)
    {
        abort_unless($request->user()->id === $order->buyer_id, 403);
        abort_unless($order->status === 'completed' && ! $order->review, 403);

        $data = $request->validate(['rating' => 'required|integer|between:1,5', 'comment' => 'nullable|string|max:500']);
        Review::create($data + ['order_id' => $order->id, 'reviewer_id' => $order->buyer_id, 'seller_id' => $order->seller_id]);

        return back()->with('success', 'Terima kasih atas ulasanmu!');
    }

    // ---------- helpers ----------
    private function authorizeParty(Request $request, Order $order): void
    {
        abort_unless(in_array($request->user()->id, [$order->buyer_id, $order->seller_id], true) || $request->user()->is_admin, 403);
    }

    private function guardBuyable(Request $request, Product $product): void
    {
        abort_if($product->user_id === $request->user()->id, 403, 'Tidak bisa membeli barang sendiri.');
        abort_if($product->seller->is_banned, 403, 'Penjual tidak aktif.');
        abort_unless($product->status === 'available', 409, 'Maaf, barang ini sudah dipesan / terjual orang lain.');
    }

    private function notify(Order $order, string $text): void
    {
        Conversation::where(['product_id' => $order->product_id, 'buyer_id' => $order->buyer_id])
            ->first()?->say($text, null, 'system');
    }
}

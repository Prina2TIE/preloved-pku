<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\Product;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $uid = $request->user()->id;
        $conversations = Conversation::with(['product.images', 'buyer', 'seller', 'latestMessage'])
            ->where(fn ($q) => $q->where('buyer_id', $uid)->orWhere('seller_id', $uid))
            ->whereHas('messages')
            ->orderByDesc('last_message_at')->get();

        return view('chat.index', compact('conversations'));
    }

    /** Dari halaman produk: buka / buat room chat dengan penjual. */
    public function start(Request $request, Product $product)
    {
        abort_if($product->user_id === $request->user()->id, 403, 'Ini barangmu sendiri.');

        $conv = Conversation::firstOrCreate(
            ['product_id' => $product->id, 'buyer_id' => $request->user()->id],
            ['seller_id' => $product->user_id]
        );

        if ($request->filled('message') && ! $conv->messages()->exists()) {
            $conv->say(substr($request->input('message'), 0, 500), $request->user());
        }

        return redirect()->route('chat.show', $conv);
    }

    public function show(Request $request, Conversation $conversation)
    {
        $this->authorizeMember($request, $conversation);
        $this->markRead($request, $conversation);
        $conversation->load(['product.images', 'buyer', 'seller']);

        return view('chat.show', [
            'conversation' => $conversation,
            'messages' => $conversation->messages()->with('sender')->get(),
            'me' => $request->user(),
        ]);
    }

    public function send(Request $request, Conversation $conversation)
    {
        $this->authorizeMember($request, $conversation);
        $product = $conversation->product;

        if ($request->input('type') === 'offer') {
            abort_unless($product->negotiable && $product->status === 'available', 422, 'Barang ini tidak bisa ditawar.');
            $data = $request->validate(['amount' => 'required|integer|min:1000|max:'.$product->price]);
            $conversation->say('Mengajukan tawaran', $request->user(), 'offer', $data['amount']);
        } else {
            $data = $request->validate(['body' => 'required|string|max:1000']);
            $conversation->say($data['body'], $request->user());
        }

        return $request->wantsJson() ? response()->json(['ok' => true]) : back();
    }

    /** Polling sederhana: balikan HTML daftar pesan. */
    public function poll(Request $request, Conversation $conversation)
    {
        $this->authorizeMember($request, $conversation);
        $this->markRead($request, $conversation);

        $messages = $conversation->messages()->with('sender')->get();
        $conversation->load('product');

        return response()->json([
            'last_id' => $messages->max('id'),
            'sig' => $messages->count().'-'.$messages->max('id').'-'.$messages->where('offer_status', '!=', 'pending')->count().'-'.$conversation->product->status,
            'html' => view('chat._messages', ['messages' => $messages, 'me' => $request->user(), 'conversation' => $conversation])->render(),
        ]);
    }

    /** Terima / tolak tawaran (hanya pihak yang menerima tawaran). */
    public function respond(Request $request, Message $message)
    {
        $conv = $message->conversation()->with('product')->first();
        $this->authorizeMember($request, $conv);

        abort_unless($message->type === 'offer' && $message->offer_status === 'pending', 422);
        abort_if($message->sender_id === $request->user()->id, 403, 'Tidak bisa menjawab tawaran sendiri.');
        $accept = $request->input('action') === 'accept';

        if ($accept) {
            abort_unless($conv->product->status === 'available', 409, 'Barang sudah tidak tersedia.');
            $conv->messages()->where('type', 'offer')->where('offer_status', 'pending')->where('id', '!=', $message->id)
                ->update(['offer_status' => 'expired']);
            $message->update(['offer_status' => 'accepted']);
            $conv->update(['agreed_price' => $message->amount]);
            $conv->say('Harga disepakati Rp'.number_format($message->amount, 0, ',', '.').'. Pembeli dapat lanjut checkout.', null, 'system');
        } else {
            $message->update(['offer_status' => 'rejected']);
            $conv->say('Tawaran Rp'.number_format($message->amount, 0, ',', '.').' ditolak.', null, 'system');
        }

        return back();
    }

    private function authorizeMember(Request $request, Conversation $c): void
    {
        abort_unless($c->includes($request->user()), 403);
    }

    private function markRead(Request $request, Conversation $c): void
    {
        $c->messages()->whereNull('read_at')->where('sender_id', '!=', $request->user()->id)->update(['read_at' => now()]);
    }
}

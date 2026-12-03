@extends('layouts.app')
@section('title', 'Pesanan '.$order->code)
@section('content')
@php
    $p = $order->product;
    $flow = $order->payment_method === 'qris'
        ? ['pending_payment' => 'Bayar via QRIS', 'waiting_confirmation' => 'Penjual cek pembayaran', 'confirmed' => 'Serah terima barang', 'completed' => 'Selesai']
        : ['waiting_confirmation' => 'Penjual setuju COD', 'confirmed' => 'Bertemu & serah terima', 'completed' => 'Selesai'];
    $keys = array_keys($flow); $idx = array_search($order->status, $keys, true);
@endphp
<div class="d-flex justify-content-between align-items-start mb-3">
    <div><h2 class="display mb-0">Pesanan {{ $order->code }}</h2><small class="text-muted">{{ $order->created_at->translatedFormat('d M Y H:i') }}</small></div>
    <span class="badge text-bg-{{ $order->status_color }} fs-6">{{ $order->status_label }}</span>
</div>
<div class="row g-4">
    <div class="col-lg-7">
        <div class="box mb-3">
            @if($order->status === 'cancelled')<div class="text-muted">Pesanan dibatalkan. Barang kembali tayang di etalase.</div>
            @else
                @foreach($flow as $k => $label)
                    @php $i = array_search($k, $keys, true); $cls = $idx !== false && $i < $idx ? 'done' : ($i === $idx ? 'now' : ''); @endphp
                    <div class="step {{ $cls }} mb-1"><i class="bx {{ $cls==='done' ? 'bxs-check-circle' : ($cls==='now' ? 'bxs-right-arrow-circle' : 'bx-circle') }}"></i>{{ $label }}</div>
                @endforeach
                @if($order->status === 'completed')<div class="step done"><i class="bx bxs-check-circle"></i> Selesai</div>@endif
            @endif
            @if($order->expires_at && $order->isOpen() && $order->status !== 'confirmed')
                <div class="small text-danger mt-2"><i class="bx bx-time"></i> Batas waktu: {{ $order->expires_at->translatedFormat('d M H:i') }}</div>
            @endif
        </div>

        {{-- Pembayaran QRIS --}}
        @if($order->payment_method === 'qris' && $order->status !== 'cancelled')
        <div class="box mb-3">
            <div class="fw-semibold mb-2">Pembayaran QRIS — @rp($order->price)</div>
            @if($isBuyer && $order->status === 'pending_payment')
                <div class="row g-3 align-items-center">
                    <div class="col-md-5 text-center">@if($order->seller->qris_url)<img class="qris-img" src="{{ $order->seller->qris_url }}" alt="QRIS">@endif<div class="small text-muted mt-1">QRIS {{ $order->seller->name }}</div></div>
                    <div class="col-md-7">
                        <p class="small text-muted">Scan QRIS, bayar tepat <strong>@rp($order->price)</strong>, lalu unggah tangkapan layar bukti bayar.</p>
                        <form method="POST" action="{{ route('orders.proof', $order) }}" enctype="multipart/form-data">@csrf
                            <input type="file" name="proof" class="form-control mb-2" accept="image/*" required>
                            <button class="btn btn-dark">Kirim bukti bayar</button>
                        </form>
                    </div>
                </div>
            @elseif($order->proof_url)
                <a href="{{ $order->proof_url }}" target="_blank"><img src="{{ $order->proof_url }}" style="max-height:260px;border-radius:8px" class="border"></a>
                <div class="small text-muted mt-1">Bukti pembayaran dari pembeli</div>
            @else<div class="text-muted small">Menunggu pembeli membayar.</div>@endif
        </div>
        @endif

        <div class="box mb-3">
            <div class="fw-semibold mb-1"><i class="bx bx-map-pin"></i> Serah terima</div>
            <div>{{ $order->meeting_point ?: 'Disepakati lewat chat' }}</div>
            @if($order->note)<div class="small text-muted">Catatan: {{ $order->note }}</div>@endif
            @if($order->status === 'confirmed')
                <div class="small mt-2">WhatsApp {{ $isBuyer ? 'penjual' : 'pembeli' }}:
                    @php $other = $isBuyer ? $order->seller : $order->buyer; $wa = preg_replace('/^0/', '62', preg_replace('/\D/', '', $other->phone ?? '')); @endphp
                    <a target="_blank" href="https://wa.me/{{ $wa }}">{{ $other->phone }}</a></div>
            @endif
        </div>

        {{-- Aksi --}}
        <div class="d-flex flex-wrap gap-2 mb-3">
            @if(! $isBuyer && $order->status === 'waiting_confirmation')
                <form method="POST" action="{{ route('orders.confirm', $order) }}">@csrf<button class="btn btn-success">{{ $order->payment_method==='qris' ? 'Pembayaran diterima' : 'Setujui COD' }}</button></form>
            @endif
            @if($order->status === 'confirmed')
                <form method="POST" action="{{ route('orders.complete', $order) }}" onsubmit="return confirm('Yakin barang sudah diserahterimakan?')">@csrf<button class="btn btn-dark">Barang sudah diterima / selesai</button></form>
            @endif
            @if($order->isOpen() && ($isBuyer ? $order->status !== 'confirmed' : true))
                <form method="POST" action="{{ route('orders.cancel', $order) }}" onsubmit="return confirm('Batalkan pesanan ini?')">@csrf<button class="btn btn-outline-danger">Batalkan</button></form>
            @endif
            @if($conversation)<a class="btn btn-outline-dark" href="{{ route('chat.show', $conversation) }}"><i class="bx bx-chat"></i> Buka chat</a>
            @elseif($isBuyer)<form method="POST" action="{{ route('chat.start', $p) }}">@csrf<button class="btn btn-outline-dark"><i class="bx bx-chat"></i> Chat penjual</button></form>@endif
        </div>

        @if($isBuyer && $order->status === 'completed')
            <div class="box">
                @if($order->review)
                    <div class="fw-semibold">Ulasanmu</div><div class="text-warning">{{ str_repeat('★', $order->review->rating) }}{{ str_repeat('☆', 5-$order->review->rating) }}</div><div class="small text-muted">{{ $order->review->comment }}</div>
                @else
                    <div class="fw-semibold mb-2">Beri ulasan untuk penjual</div>
                    <form method="POST" action="{{ route('orders.review', $order) }}">@csrf
                        <select name="rating" class="form-select mb-2 w-auto">@for($i=5;$i>=1;$i--)<option value="{{ $i }}">{{ str_repeat('★', $i) }} ({{ $i }})</option>@endfor</select>
                        <textarea name="comment" rows="2" class="form-control mb-2" placeholder="Barang sesuai? Penjual ramah?"></textarea>
                        <button class="btn btn-dark btn-sm">Kirim ulasan</button>
                    </form>
                @endif
            </div>
        @endif
    </div>
    <div class="col-lg-5">
        <div class="box">
            <a href="{{ route('products.show', $p) }}" class="d-flex gap-3 text-decoration-none">
                <img src="{{ $p->cover_url }}" style="width:90px;height:112px;object-fit:cover;border-radius:8px">
                <div><div class="fw-semibold">{{ $p->title }}</div><div class="small text-muted">{{ $p->condition_label }}@if($p->size) · {{ $p->size }}@endif</div><div class="fw-bold mt-1">@rp($order->price)</div></div>
            </a>
            <hr class="my-3">
            <div class="small"><div>Pembeli: <strong>{{ $order->buyer->name }}</strong></div><div>Penjual: <a href="{{ route('seller.show', $order->seller) }}"><strong>{{ $order->seller->name }}</strong></a></div><div>Metode: <strong>{{ strtoupper($order->payment_method) }}</strong></div></div>
        </div>
    </div>
</div>
@endsection

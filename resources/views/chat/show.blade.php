@extends('layouts.app')
@section('title', 'Chat dengan '.$conversation->other($me)->name)
@section('content')
@php $p = $conversation->product; $other = $conversation->other($me); $isBuyer = $me->id === $conversation->buyer_id; @endphp
<div class="row justify-content-center"><div class="col-lg-8">
    <div class="d-flex align-items-center gap-3 mb-3">
        <a href="{{ route('chat.index') }}" class="text-dark fs-4"><i class="bx bx-arrow-back"></i></a>
        <span class="avatar">{{ $other->initial }}</span>
        <div><div class="fw-semibold">{{ $other->name }}</div><small class="text-muted">{{ $isBuyer ? 'Penjual' : 'Pembeli' }}</small></div>
    </div>
    <a href="{{ route('products.show', $p) }}" class="box d-flex gap-3 text-decoration-none align-items-center mb-3 py-2">
        <img src="{{ $p->cover_url }}" style="width:48px;height:60px;object-fit:cover;border-radius:6px">
        <div class="flex-grow-1"><div class="small fw-semibold">{{ $p->title }}</div>
            <div class="small">@rp($p->price) @if($conversation->agreed_price)<span class="text-success">→ sepakat @rp($conversation->agreed_price)</span>@endif</div></div>
        <span class="badge text-bg-{{ $p->status==='available' ? 'success' : 'secondary' }}">{{ ['available'=>'Tersedia','reserved'=>'Dipesan','sold'=>'Terjual','hidden'=>'Disembunyikan'][$p->status] }}</span>
    </a>

    @if($isBuyer && $p->status === 'available' && $conversation->agreed_price)
        <div class="alert alert-success d-flex justify-content-between align-items-center py-2">Harga disepakati: <strong>@rp($conversation->agreed_price)</strong> <a class="btn btn-success btn-sm" href="{{ route('checkout', $p) }}">Checkout</a></div>
    @endif

    <div id="chatBox" class="chat-wrap mb-3" data-poll="{{ route('chat.poll', $conversation) }}"
         data-sig="{{ $messages->count().'-'.$messages->max('id').'-'.$messages->where('offer_status','!=','pending')->count().'-'.$p->status }}">
        @include('chat._messages', ['messages' => $messages, 'me' => $me, 'conversation' => $conversation])
    </div>

    <form method="POST" action="{{ route('chat.send', $conversation) }}" class="d-flex gap-2 mb-2">@csrf
        <input name="body" class="form-control" placeholder="Tulis pesan..." autocomplete="off" required>
        <button class="btn btn-dark"><i class="bx bx-send"></i></button>
    </form>

    @if($p->negotiable && $p->status === 'available')
        <form method="POST" action="{{ route('chat.send', $conversation) }}" class="box d-flex gap-2 align-items-center py-2">@csrf
            <input type="hidden" name="type" value="offer">
            <i class="bx bx-purchase-tag-alt fs-4"></i>
            <input type="number" name="amount" class="form-control" min="1000" max="{{ $p->price }}" placeholder="{{ $isBuyer ? 'Tawar harga (maks '.number_format($p->price,0,',','.').')' : 'Ajukan harga balik' }}" required>
            <button class="btn btn-accent text-nowrap">Ajukan {{ $isBuyer ? 'tawaran' : 'harga' }}</button>
        </form>
    @endif
</div></div>
@endsection

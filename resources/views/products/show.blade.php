@extends('layouts.app')
@section('title', $product->title)
@section('content')
@php $me = auth()->user(); $isOwner = $me && $me->id === $product->user_id; @endphp
<nav class="small text-muted mb-3"><a href="{{ route('products.index') }}">Jelajah</a> / <a href="{{ route('products.index', ['category' => $product->category->slug]) }}">{{ $product->category->name }}</a></nav>
<div class="row g-4">
    <div class="col-md-6">
        <div class="gallery-main mb-2"><img id="mainImg" src="{{ $product->cover_url }}" alt="{{ $product->title }}"></div>
        @if($product->images->count() > 1)
            <div class="d-flex gap-2 flex-wrap">@foreach($product->images as $i => $img)<img class="thumb {{ $i===0 ? 'active' : '' }}" data-thumb="{{ $img->url }}" src="{{ $img->url }}" alt="">@endforeach</div>
        @endif
    </div>
    <div class="col-md-6">
        @if($product->status === 'sold')<span class="badge text-bg-danger mb-2">Terjual</span>
        @elseif($product->status === 'reserved')<span class="badge text-bg-warning mb-2">Sedang dipesan pembeli lain</span>
        @elseif($product->status === 'hidden')<span class="badge text-bg-secondary mb-2">Disembunyikan</span>@endif
        <h1 class="fs-2 display">{{ $product->title }}</h1>
        <div class="price-big my-2">@rp($product->price) @if($product->negotiable)<span class="badge text-bg-light fs-6 fw-normal">Bisa nego</span>@endif</div>
        @if($conversation?->agreed_price)<div class="alert alert-success py-2">Harga kesepakatanmu: <strong>@rp($conversation->agreed_price)</strong></div>@endif

        <table class="table table-sm w-auto mb-3"><tbody>
            <tr><td class="text-muted pe-4">Kondisi</td><td>{{ $product->condition_label }}</td></tr>
            @if($product->size)<tr><td class="text-muted">Ukuran</td><td>{{ $product->size }}</td></tr>@endif
            @if($product->brand)<tr><td class="text-muted">Merek</td><td>{{ $product->brand }}</td></tr>@endif
            <tr><td class="text-muted">Lokasi</td><td><i class="bx bx-map"></i> {{ $product->kecamatan }}, Pekanbaru</td></tr>
            @if($product->meeting_point)<tr><td class="text-muted">Titik temu</td><td>{{ $product->meeting_point }}</td></tr>@endif
            <tr><td class="text-muted">Dilihat</td><td>{{ $product->views }}x</td></tr>
        </tbody></table>

        @if($isOwner)
            <div class="d-flex gap-2"><a class="btn btn-dark" href="{{ route('products.edit', $product) }}">Ubah barang</a><a class="btn btn-outline-dark" href="{{ route('lapak') }}">Lapak saya</a></div>
        @elseif($product->status === 'available')
            @auth
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-accent btn-lg flex-grow-1" href="{{ route('checkout', $product) }}"><i class="bx bx-cart"></i> Beli sekarang</a>
                    <form method="POST" action="{{ route('chat.start', $product) }}">@csrf
                        <input type="hidden" name="message" value="Halo kak, barang &quot;{{ $product->title }}&quot; masih ada?">
                        <button class="btn btn-outline-dark btn-lg"><i class="bx bx-chat"></i> {{ $product->negotiable ? 'Chat & Nego' : 'Chat' }}</button>
                    </form>
                    <form method="POST" action="{{ route('wishlist.toggle', $product) }}">@csrf<button class="btn btn-outline-secondary btn-lg" title="Wishlist"><i class="bx {{ $wished ? 'bxs-heart text-danger' : 'bx-heart' }}"></i></button></form>
                </div>
            @else
                <a class="btn btn-dark btn-lg w-100" href="{{ route('login') }}">Masuk untuk membeli / nego</a>
            @endauth
        @else
            <button class="btn btn-secondary btn-lg w-100" disabled>{{ $product->status === 'sold' ? 'Sudah terjual' : 'Tidak tersedia' }}</button>
        @endif

        <h6 class="mt-4">Deskripsi</h6>
        <p class="text-muted" style="white-space:pre-line">{{ $product->description }}</p>

        <a href="{{ route('seller.show', $product->seller) }}" class="box d-flex align-items-center gap-3 text-decoration-none mt-3">
            <span class="avatar">{{ $product->seller->initial }}</span>
            <div class="flex-grow-1"><div class="fw-semibold">{{ $product->seller->name }}</div>
                <div class="small text-muted">{{ $product->seller->campus ?: $product->seller->kecamatan }} · {{ $sellerCount }} barang tayang
                    @if($product->seller->avg_rating) · <i class="bx bxs-star text-warning"></i> {{ $product->seller->avg_rating }}@endif</div></div>
            <i class="bx bx-chevron-right"></i>
        </a>
        <div class="small text-muted mt-3"><i class="bx bx-shield-quarter"></i> Tips: bertemu di tempat ramai (kampus/mal) dan cek barang sebelum membayar.</div>
    </div>
</div>

@if($similar->count())
<h2 class="section-title mt-5">Barang serupa</h2>
<div class="row g-3">@foreach($similar as $product)<div class="col-6 col-md-3">@include('partials.product-card')</div>@endforeach</div>
@endif
@endsection

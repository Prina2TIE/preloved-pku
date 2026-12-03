@php $wished = auth()->check() && auth()->user()->wishlist->contains('id', $product->id); @endphp
<div class="position-relative">
    @auth
        <form class="wish" method="POST" action="{{ route('wishlist.toggle', $product) }}">@csrf
            <button class="{{ $wished ? 'on' : '' }}" title="Simpan"><i class="bx {{ $wished ? 'bxs-heart' : 'bx-heart' }}"></i></button>
        </form>
    @endauth
    <a class="pcard" href="{{ route('products.show', $product) }}">
        <div class="ph">
            <img src="{{ $product->cover_url }}" alt="{{ $product->title }}" loading="lazy">
            @if($product->status === 'reserved')<span class="tag reserved">Dipesan</span>
            @elseif($product->status === 'sold')<span class="tag sold">Terjual</span>
            @elseif($product->condition === 'seperti_baru')<span class="tag">Seperti baru</span>@endif
        </div>
        <div class="title">{{ $product->title }}</div>
        <div class="price">@rp($product->price) @if($product->negotiable)<small class="text-muted fw-normal">· nego</small>@endif</div>
        <div class="meta"><i class="bx bx-map"></i> {{ $product->kecamatan }}@if($product->size) · {{ $product->size }}@endif</div>
    </a>
</div>

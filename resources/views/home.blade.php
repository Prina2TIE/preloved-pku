@extends('layouts.app')
@section('title', 'Thrift & Barang Bekas Mahasiswa Pekanbaru')
@section('content')
<section class="hero rounded-4 p-4 p-md-5 mb-5">
    <div class="row align-items-center g-4">
        <div class="col-md-7">
            <span class="badge text-bg-dark mb-3">{{ $totalActive }} barang siap dipinang</span>
            <h1 class="display fw-bold">Barang bekas berkualitas, <span class="text-accent">dekat kampusmu.</span></h1>
            <p class="lead text-muted">Cari baju, jaket, kipas, buku kuliah, sampai perabot kos dari sesama mahasiswa di Pekanbaru. Satu barang, satu pemilik — harga bersahabat, COD di titik temu kampus.</p>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('products.index') }}" class="btn btn-dark btn-lg px-4">Mulai belanja</a>
                <a href="{{ route('products.create') }}" class="btn btn-outline-dark btn-lg px-4">Jual barangmu</a>
            </div>
        </div>
        <div class="col-md-5 d-none d-md-block">
            <div class="row g-2">
                @foreach($latest->take(4) as $p)
                    <div class="col-6"><a href="{{ route('products.show', $p) }}"><img class="w-100 rounded-3" style="aspect-ratio:4/5;object-fit:cover" src="{{ $p->cover_url }}" alt=""></a></div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="row g-3 text-center mb-5">
    @foreach([['bx-map-pin','Hanya Pekanbaru','Lokasi barang & titik temu dibatasi 15 kecamatan di Pekanbaru.'],['bx-qr-scan','QRIS atau COD','Bayar via QRIS penjual, atau bertemu langsung di kampus.'],['bx-chat','Nego di chat','Tawar langsung di room chat, harga disepakati otomatis ke checkout.'],['bx-lock-alt','Barang ditahan','Begitu dipesan, barang dikunci untukmu — tidak rebutan.']] as [$i,$t,$d])
        <div class="col-6 col-md-3"><div class="box h-100"><i class="bx {{ $i }} fs-2"></i><div class="fw-semibold">{{ $t }}</div><div class="small text-muted">{{ $d }}</div></div></div>
    @endforeach
</section>

<h2 class="section-title">Kategori</h2>
<div class="row g-3 mb-5">
    @foreach($categories as $c)
        <div class="col-4 col-md-2 col-lg"><a class="cat-pill" href="{{ route('products.index', ['category' => $c->slug]) }}"><i class="bx {{ $c->icon }}"></i>{{ $c->name }}<small class="text-muted">{{ $c->products_count }} barang</small></a></div>
    @endforeach
</div>

@if($brands->count())
<h2 class="section-title">Merek</h2>
<div class="d-flex flex-wrap gap-2 mb-5">@foreach($brands as $b)<a class="btn btn-outline-dark btn-sm rounded-pill" href="{{ route('products.index', ['brand' => $b]) }}">{{ $b }}</a>@endforeach</div>
@endif

@if($cheap->count())
<h2 class="section-title">Di bawah Rp50.000 <small class="fs-6 text-muted">cocok buat kantong mahasiswa</small></h2>
<div class="row g-3 mb-5">@foreach($cheap as $product)<div class="col-6 col-md-3">@include('partials.product-card')</div>@endforeach</div>
@endif

<h2 class="section-title">Baru ditambahkan</h2>
<div class="row g-3">
    @foreach($latest as $product)
        <div class="col-6 col-md-4 col-lg-3">
            @include('partials.product-card')
        </div>
    @endforeach
</div>
<div class="text-center mt-4">
    <a href="{{ route('products.index') }}" class="btn btn-outline-dark px-4">Lihat semua</a>
</div>
@endsection

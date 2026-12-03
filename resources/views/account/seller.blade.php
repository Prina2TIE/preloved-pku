@extends('layouts.app')
@section('title', 'Lapak '.$seller->name)
@section('content')
<div class="box d-flex gap-3 align-items-center mb-4">
    <span class="avatar" style="width:64px;height:64px;font-size:1.6rem">{{ $seller->initial }}</span>
    <div><h2 class="display fs-3 mb-0">{{ $seller->name }}</h2>
        <div class="text-muted small">{{ $seller->campus ?: 'Mahasiswa' }} · {{ $seller->kecamatan }}, Pekanbaru</div>
        <div class="small">@if($seller->avg_rating)<i class="bx bxs-star text-warning"></i> {{ $seller->avg_rating }} ({{ $reviews->count() }} ulasan) · @endif{{ $soldCount }} terjual · bergabung {{ $seller->created_at->translatedFormat('M Y') }}</div>
        @if($seller->bio)<div class="small mt-1">{{ $seller->bio }}</div>@endif</div>
</div>
<h3 class="section-title fs-4">Barang dijual</h3>
<div class="row g-3 mb-5">@forelse($products as $product)<div class="col-6 col-md-3">@include('partials.product-card')</div>@empty<p class="text-muted">Tidak ada barang tayang.</p>@endforelse</div>
@if($reviews->count())
<h3 class="section-title fs-4">Ulasan pembeli</h3>
@foreach($reviews as $r)<div class="box mb-2"><div class="text-warning">{{ str_repeat('★', $r->rating) }}{{ str_repeat('☆', 5-$r->rating) }} <span class="text-dark small ms-2">{{ $r->reviewer->name }}</span></div><div class="small text-muted">{{ $r->comment }}</div></div>@endforeach
@endif
@endsection

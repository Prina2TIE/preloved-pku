@extends('layouts.app')
@section('title', 'Wishlist')
@section('content')
<h2 class="display mb-4">Wishlist saya</h2>
@if($products->count())
    <div class="row g-3">@foreach($products as $product)<div class="col-6 col-md-3">@include('partials.product-card')</div>@endforeach</div>
@else
    <p class="text-muted">Belum ada barang tersimpan. Ketuk ikon hati pada barang yang kamu suka.</p>
@endif
@endsection

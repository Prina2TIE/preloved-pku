@extends('layouts.app')
@section('title', 'Admin')
@section('content')
<h2 class="display mb-3">Panel admin</h2>@include('admin._nav')
<div class="row g-3 mb-4">@foreach($stats as $l => $v)<div class="col-6 col-md"><div class="box"><div class="small text-muted">{{ $l }}</div><div class="fs-4 fw-bold">{{ $v }}</div></div></div>@endforeach</div>
<div class="row g-4">
    <div class="col-md-5"><div class="box"><div class="fw-semibold mb-2">Barang tayang per kecamatan</div>
        @forelse($byKecamatan as $k)<div class="d-flex justify-content-between border-bottom py-1"><span>{{ $k->kecamatan }}</span><strong>{{ $k->total }}</strong></div>@empty<span class="text-muted">-</span>@endforelse</div></div>
    <div class="col-md-7"><div class="box"><div class="fw-semibold mb-2">Pesanan terbaru</div>
        @forelse($recent as $o)<div class="d-flex justify-content-between border-bottom py-1 small"><span>{{ $o->code }} · {{ $o->product->title }}</span><span class="badge text-bg-{{ $o->status_color }}">{{ $o->status_label }}</span></div>@empty<span class="text-muted">Belum ada.</span>@endforelse</div></div>
</div>
@endsection

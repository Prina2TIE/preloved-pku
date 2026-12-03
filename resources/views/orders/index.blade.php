@extends('layouts.app')
@section('title', $tab === 'jual' ? 'Penjualan' : 'Pesanan Saya')
@section('content')
<ul class="nav nav-pills mb-4">
    <li class="nav-item"><a class="nav-link {{ $tab==='beli' ? 'active bg-dark' : 'text-dark' }}" href="{{ route('orders.index') }}">Pembelian saya</a></li>
    <li class="nav-item"><a class="nav-link {{ $tab==='jual' ? 'active bg-dark' : 'text-dark' }}" href="{{ route('orders.index', ['tab'=>'jual']) }}">Penjualan saya</a></li>
</ul>
@forelse($orders as $o)
    <a href="{{ route('orders.show', $o) }}" class="box d-flex gap-3 mb-3 text-decoration-none align-items-center">
        <img src="{{ $o->product->cover_url }}" style="width:64px;height:80px;object-fit:cover;border-radius:8px">
        <div class="flex-grow-1">
            <div class="fw-semibold">{{ $o->product->title }}</div>
            <div class="small text-muted">{{ $o->code }} · {{ $tab==='jual' ? 'Pembeli: '.$o->buyer->name : 'Penjual: '.$o->seller->name }} · {{ strtoupper($o->payment_method) }}</div>
            <div>@rp($o->price)</div>
        </div>
        <span class="badge text-bg-{{ $o->status_color }}">{{ $o->status_label }}</span>
    </a>
@empty
    <p class="text-muted">Belum ada {{ $tab==='jual' ? 'penjualan' : 'pesanan' }}.</p>
@endforelse
@endsection

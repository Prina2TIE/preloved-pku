@extends('layouts.app')
@section('title', 'Admin - Pesanan')
@section('content')
<h2 class="display mb-3">Pesanan</h2>@include('admin._nav')
<div class="box p-0 overflow-hidden"><table class="table align-middle mb-0"><thead class="table-light"><tr><th>Kode</th><th>Barang</th><th>Pembeli</th><th>Penjual</th><th>Total</th><th>Metode</th><th>Status</th></tr></thead><tbody>
@foreach($orders as $o)<tr><td><a href="{{ route('orders.show', $o) }}">{{ $o->code }}</a></td><td>{{ $o->product->title }}</td><td>{{ $o->buyer->name }}</td><td>{{ $o->seller->name }}</td><td>@rp($o->price)</td><td>{{ strtoupper($o->payment_method) }}</td><td><span class="badge text-bg-{{ $o->status_color }}">{{ $o->status_label }}</span></td></tr>@endforeach
</tbody></table></div><div class="mt-3">{{ $orders->links() }}</div>
@endsection

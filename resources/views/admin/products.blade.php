@extends('layouts.app')
@section('title', 'Admin - Barang')
@section('content')
<h2 class="display mb-3">Barang</h2>@include('admin._nav')
<form class="mb-3 w-50"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul"></form>
<div class="box p-0 overflow-hidden"><table class="table align-middle mb-0"><thead class="table-light"><tr><th>Barang</th><th>Penjual</th><th>Harga</th><th>Status</th><th></th></tr></thead><tbody>
@foreach($products as $p)<tr><td><a href="{{ route('products.show', $p) }}">{{ $p->title }}</a></td><td>{{ $p->seller->name }}</td><td>@rp($p->price)</td><td>{{ $p->status }}</td>
<td class="text-end">@if(in_array($p->status, ['available','hidden']))<form method="POST" action="{{ route('admin.products.takedown', $p) }}">@csrf<button class="btn btn-sm btn-outline-dark">{{ $p->status==='hidden' ? 'Tayangkan' : 'Turunkan' }}</button></form>@endif</td></tr>@endforeach
</tbody></table></div><div class="mt-3">{{ $products->links() }}</div>
@endsection

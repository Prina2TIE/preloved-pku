@extends('layouts.app')
@section('title', 'Lapak Saya')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h2 class="display mb-0">Lapak saya</h2><a class="btn btn-accent" href="{{ route('products.create') }}"><i class="bx bx-plus"></i> Jual barang</a></div>
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3"><div class="box"><div class="text-muted small">Barang tayang</div><div class="fs-3 fw-bold">{{ $products->where('status','available')->count() }}</div></div></div>
    <div class="col-6 col-md-3"><div class="box"><div class="text-muted small">Terjual</div><div class="fs-3 fw-bold">{{ $products->where('status','sold')->count() }}</div></div></div>
    <div class="col-6 col-md-3"><div class="box"><div class="text-muted small">Pendapatan</div><div class="fs-3 fw-bold">@rp($sold)</div></div></div>
    <div class="col-6 col-md-3"><a href="{{ route('orders.index', ['tab'=>'jual']) }}" class="box d-block text-decoration-none"><div class="text-muted small">Pesanan perlu diproses</div><div class="fs-3 fw-bold {{ $pendingOrders ? 'text-accent' : '' }}">{{ $pendingOrders }}</div></a></div>
</div>
@if(! auth()->user()->qris_path)<div class="alert alert-warning">Kamu belum memasang QRIS. <a href="{{ route('account.edit') }}">Unggah sekarang</a> supaya pembeli bisa bayar non-tunai.</div>@endif
<div class="box p-0 overflow-hidden"><table class="table align-middle mb-0">
    <thead class="table-light"><tr><th>Barang</th><th>Harga</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @forelse($products as $p)
        <tr>
            <td><a href="{{ route('products.show', $p) }}" class="d-flex gap-2 align-items-center text-decoration-none"><img src="{{ $p->cover_url }}" style="width:44px;height:54px;object-fit:cover;border-radius:6px"><span>{{ $p->title }}</span></a></td>
            <td>@rp($p->price)</td>
            <td><span class="badge text-bg-{{ ['available'=>'success','reserved'=>'warning','sold'=>'danger','hidden'=>'secondary'][$p->status] }}">{{ ['available'=>'Tayang','reserved'=>'Dipesan','sold'=>'Terjual','hidden'=>'Disembunyikan'][$p->status] }}</span></td>
            <td class="text-end text-nowrap">
                @if(in_array($p->status, ['available','hidden']))
                    <a class="btn btn-sm btn-outline-dark" href="{{ route('products.edit', $p) }}">Ubah</a>
                    <form class="d-inline" method="POST" action="{{ route('products.hide', $p) }}">@csrf<button class="btn btn-sm btn-outline-secondary">{{ $p->status==='hidden' ? 'Tayangkan' : 'Sembunyikan' }}</button></form>
                    <form class="d-inline" method="POST" action="{{ route('products.destroy', $p) }}" onsubmit="return confirm('Hapus barang ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form>
                @endif
            </td>
        </tr>
    @empty<tr><td colspan="4" class="text-center text-muted py-4">Belum ada barang. Yuk jual barang bekasmu!</td></tr>@endforelse
    </tbody></table></div>
@endsection

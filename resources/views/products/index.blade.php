@extends('layouts.app')
@section('title', 'Jelajah Barang')
@section('content')
<div class="row g-4">
    <aside class="col-lg-3">
        <form class="box filter-box" method="GET">
            <input type="hidden" name="q" value="{{ request('q') }}">
            <div class="fw-semibold mb-2"><i class="bx bx-filter-alt"></i> Filter</div>
            <div class="mb-2"><label>Kategori</label><select name="category" class="form-select form-select-sm"><option value="">Semua</option>@foreach($categories as $c)<option value="{{ $c->slug }}" @selected(request('category')===$c->slug)>{{ $c->name }}</option>@endforeach</select></div>
            <div class="mb-2"><label>Kecamatan</label><select name="kecamatan" class="form-select form-select-sm"><option value="">Semua Pekanbaru</option>@foreach($kecamatan as $k)<option @selected(request('kecamatan')===$k)>{{ $k }}</option>@endforeach</select></div>
            <div class="mb-2"><label>Merek</label><select name="brand" class="form-select form-select-sm"><option value="">Semua</option>@foreach($brands as $b)<option @selected(request('brand')===$b)>{{ $b }}</option>@endforeach</select></div>
            <div class="mb-2"><label>Kondisi</label><select name="condition" class="form-select form-select-sm"><option value="">Semua</option>@foreach($conditions as $k=>$v)<option value="{{ $k }}" @selected(request('condition')===$k)>{{ $v }}</option>@endforeach</select></div>
            <div class="row g-2 mb-2"><div class="col"><label>Harga min</label><input type="number" name="min" value="{{ request('min') }}" class="form-control form-control-sm"></div><div class="col"><label>Harga maks</label><input type="number" name="max" value="{{ request('max') }}" class="form-control form-control-sm"></div></div>
            <div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="nego" value="1" id="nego" @checked(request('nego')==='1')><label class="form-check-label" for="nego">Bisa nego</label></div>
            <div class="mb-3"><label>Urutkan</label><select name="sort" class="form-select form-select-sm">@foreach(['terbaru'=>'Terbaru','termurah'=>'Termurah','termahal'=>'Termahal','terpopuler'=>'Terpopuler'] as $k=>$v)<option value="{{ $k }}" @selected(request('sort')===$k)>{{ $v }}</option>@endforeach</select></div>
            <button class="btn btn-dark btn-sm w-100">Terapkan</button>
            <a href="{{ route('products.index') }}" class="btn btn-link btn-sm w-100 text-muted">Reset</a>
        </form>
    </aside>
    <section class="col-lg-9">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="display mb-0 fs-3">{{ request('q') ? 'Hasil "'.request('q').'"' : 'Semua barang' }}</h2>
            <span class="text-muted small">{{ $products->total() }} barang</span>
        </div>
        @if($products->count())
            <div class="row g-3">
                @foreach($products as $product)
                    <div class="col-6 col-md-4">
                        @include('partials.product-card')
                    </div>
                @endforeach
            </div>
            <div class="mt-4">{{ $products->links() }}</div>
        @else
            <div class="text-center text-muted py-5">
                <i class="bx bx-search-alt fs-1"></i>
                <p>Belum ada barang yang cocok. Coba ubah filter.</p>
            </div>
        @endif
    </section>
</div>
@endsection

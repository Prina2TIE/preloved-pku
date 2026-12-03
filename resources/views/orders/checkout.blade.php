@extends('layouts.app')
@section('title', 'Checkout')
@section('content')
<h2 class="display mb-4">Checkout</h2>
<form method="POST" action="{{ route('checkout.store', $product) }}" class="row g-4">@csrf
    <div class="col-lg-7">
        <div class="box mb-3">
            <div class="fw-semibold mb-2">Metode pembayaran</div>
            <div class="form-check box mb-2 {{ $hasQris ? '' : 'opacity-50' }}">
                <input class="form-check-input" type="radio" name="payment_method" value="qris" id="m1" @checked(old('payment_method', $hasQris ? 'qris' : 'cod')==='qris') @disabled(! $hasQris)>
                <label class="form-check-label w-100" for="m1"><i class="bx bx-qr-scan"></i> <strong>QRIS</strong><br><small class="text-muted">{{ $hasQris ? 'Scan QRIS penjual, lalu unggah bukti bayar. Batas waktu 24 jam.' : 'Penjual belum memasang QRIS.' }}</small></label>
            </div>
            <div class="form-check box">
                <input class="form-check-input" type="radio" name="payment_method" value="cod" id="m2" @checked(old('payment_method', $hasQris ? 'qris' : 'cod')==='cod')>
                <label class="form-check-label w-100" for="m2"><i class="bx bx-handshake"></i> <strong>COD (bayar di tempat)</strong><br><small class="text-muted">Bertemu penjual di titik temu, bayar tunai / QRIS langsung saat serah terima.</small></label>
            </div>
        </div>
        <div class="box mb-3">
            <div class="fw-semibold mb-2">Titik temu serah terima</div>
            <select name="meeting_point" class="form-select mb-2">
                <option value="">Pilih titik temu...</option>
                @foreach($meetingPoints as $kec => $pts)<optgroup label="{{ $kec }}">@foreach($pts as $pt)<option @selected(old('meeting_point', $product->meeting_point)===$pt)>{{ $pt }}</option>@endforeach</optgroup>@endforeach
            </select>
            <small class="text-muted">Wajib untuk COD. Untuk QRIS, ini tempat pengambilan barang.</small>
            <textarea name="note" rows="2" class="form-control mt-3" placeholder="Catatan untuk penjual (opsional), mis. jam bertemu">{{ old('note') }}</textarea>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="box">
            <div class="d-flex gap-3"><img src="{{ $product->cover_url }}" style="width:80px;height:100px;object-fit:cover;border-radius:8px"><div><div class="fw-semibold">{{ $product->title }}</div><div class="small text-muted">{{ $product->seller->name }} · {{ $product->kecamatan }}</div></div></div>
            <hr>
            <div class="d-flex justify-content-between"><span>Harga barang</span><span class="@if($negotiated) text-decoration-line-through text-muted @endif">@rp($product->price)</span></div>
            @if($negotiated)<div class="d-flex justify-content-between text-success"><span>Harga nego disepakati</span><strong>@rp($price)</strong></div>@endif
            <div class="d-flex justify-content-between"><span>Ongkir</span><span>Rp0 (ketemuan)</span></div>
            <hr><div class="d-flex justify-content-between fs-5 fw-bold"><span>Total</span><span>@rp($price)</span></div>
            <button class="btn btn-accent w-100 mt-3 btn-lg">Buat pesanan</button>
            <small class="text-muted d-block mt-2">Barang langsung ditahan untukmu. Pesanan yang tidak diproses akan otomatis batal.</small>
        </div>
    </div>
</form>
@endsection

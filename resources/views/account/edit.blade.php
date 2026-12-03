@extends('layouts.app')
@section('title', 'Profil & QRIS')
@section('content')
<div class="row justify-content-center"><div class="col-lg-7">
<h2 class="display mb-3">Profil & QRIS</h2>
<form method="POST" action="{{ route('account.update') }}" enctype="multipart/form-data" class="box">@csrf @method('PUT')
    <div class="mb-3"><label class="form-label">Nama</label><input name="name" value="{{ old('name', $user->name) }}" class="form-control" required></div>
    <div class="row">
        <div class="col-md-6 mb-3"><label class="form-label">No. WhatsApp</label><input name="phone" value="{{ old('phone', $user->phone) }}" class="form-control" required></div>
        <div class="col-md-6 mb-3"><label class="form-label">Kecamatan</label><select name="kecamatan" class="form-select" required>@foreach($kecamatan as $k)<option @selected(old('kecamatan', $user->kecamatan)===$k)>{{ $k }}</option>@endforeach</select></div>
    </div>
    <div class="mb-3"><label class="form-label">Kampus</label><input name="campus" value="{{ old('campus', $user->campus) }}" class="form-control"></div>
    <div class="mb-3"><label class="form-label">Bio lapak</label><textarea name="bio" rows="2" class="form-control">{{ old('bio', $user->bio) }}</textarea></div>
    <hr>
    <div class="mb-3"><label class="form-label fw-semibold">QRIS penjual</label>
        <p class="small text-muted">Unggah gambar QRIS-mu agar pembeli bisa membayar lewat QRIS. Tanpa ini, pembeli hanya bisa COD.</p>
        @if($user->qris_url)<img class="qris-img d-block mb-2" src="{{ $user->qris_url }}"><div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="remove_qris" value="1" id="rq"><label class="form-check-label" for="rq">Hapus QRIS</label></div>@endif
        <input type="file" name="qris" class="form-control" accept="image/*"></div>
    <hr>
    <div class="row"><div class="col-md-6 mb-3"><label class="form-label">Kata sandi baru</label><input type="password" name="password" class="form-control"></div>
        <div class="col-md-6 mb-3"><label class="form-label">Ulangi</label><input type="password" name="password_confirmation" class="form-control"></div></div>
    <button class="btn btn-dark px-4">Simpan</button>
</form></div></div>
@endsection

@extends('layouts.app')
@section('title', 'Daftar')
@section('content')
<div class="row justify-content-center"><div class="col-md-7 col-lg-5">
    <h2 class="display mb-3">Daftar akun</h2>
    <form method="POST" class="box">@csrf
        <div class="mb-3"><label class="form-label">Nama lengkap</label><input name="name" value="{{ old('name') }}" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" value="{{ old('email') }}" class="form-control" required></div>
        <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label">Kata sandi</label><input type="password" name="password" class="form-control" required></div>
            <div class="col-md-6 mb-3"><label class="form-label">Ulangi kata sandi</label><input type="password" name="password_confirmation" class="form-control" required></div>
        </div>
        <div class="mb-3"><label class="form-label">No. WhatsApp</label><input name="phone" value="{{ old('phone') }}" class="form-control" placeholder="081234567890" required></div>
        <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label">Kecamatan (Pekanbaru)</label>
                <select name="kecamatan" class="form-select" required><option value="">Pilih...</option>@foreach($kecamatan as $k)<option @selected(old('kecamatan')===$k)>{{ $k }}</option>@endforeach</select></div>
            <div class="col-md-6 mb-3"><label class="form-label">Kampus (opsional)</label><input name="campus" value="{{ old('campus') }}" class="form-control" placeholder="Universitas Riau"></div>
        </div>
        <button class="btn btn-dark w-100">Buat akun</button>
        <p class="small text-muted mt-3 mb-0">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
    </form>
</div></div>
@endsection

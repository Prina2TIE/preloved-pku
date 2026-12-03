@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class="row justify-content-center"><div class="col-md-5 col-lg-4">
    <h2 class="display mb-3">Masuk</h2>
    <form method="POST" class="box">@csrf
        <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus></div>
        <div class="mb-3"><label class="form-label">Kata sandi</label><input type="password" name="password" class="form-control" required></div>
        <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember" id="rm"><label class="form-check-label" for="rm">Ingat saya</label></div>
        <button class="btn btn-dark w-100">Masuk</button>
        <p class="small text-muted mt-3 mb-0">Belum punya akun? <a href="{{ route('register') }}">Daftar</a><br>Demo: <code>budi@preloved.test</code> / <code>password</code></p>
    </form>
</div></div>
@endsection

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Preloved Pekanbaru') | Preloved Pekanbaru</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300..700&family=Playfair+Display:wght@500..800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
<div class="topbar">📍 Khusus Kota Pekanbaru — COD di titik temu kampus atau bayar QRIS</div>

<nav class="navbar navbar-expand-lg bg-white sticky-top">
    <div class="container">
        <a class="brand me-lg-4" href="{{ route('home') }}">Preloved<span>.</span>Pku</a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav">
            <form class="d-flex flex-grow-1 my-2 my-lg-0 me-lg-3" action="{{ route('products.index') }}">
                <div class="input-group">
                    <input class="form-control" name="q" value="{{ request('q') }}" placeholder="Cari jaket, kipas, buku kuliah...">
                    <button class="btn btn-dark"><i class="bx bx-search"></i></button>
                </div>
            </form>
            <ul class="navbar-nav align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">Jelajah</a></li>
                @auth
                    <li class="nav-item"><a class="nav-link" href="{{ route('wishlist') }}"><i class="bx bx-heart"></i> Wishlist</a></li>
                    <li class="nav-item">
                        <a class="nav-link position-relative" href="{{ route('chat.index') }}"><i class="bx bx-chat"></i> Chat
                            @if(($u = auth()->user()->unreadMessagesCount()) > 0)
                                <span class="badge rounded-pill bg-danger">{{ $u }}</span>
                            @endif
                        </a>
                    </li>
                    <li class="nav-item"><a class="btn btn-accent btn-sm px-3" href="{{ route('products.create') }}"><i class="bx bx-plus"></i> Jual</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown" href="#">
                            <span class="avatar" style="width:30px;height:30px;font-size:.8rem">{{ auth()->user()->initial }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><span class="dropdown-item-text small text-muted">{{ auth()->user()->name }}</span></li>
                            <li><a class="dropdown-item" href="{{ route('lapak') }}">Lapak saya</a></li>
                            <li><a class="dropdown-item" href="{{ route('orders.index') }}">Pesanan saya</a></li>
                            <li><a class="dropdown-item" href="{{ route('orders.index', ['tab' => 'jual']) }}">Penjualan</a></li>
                            <li><a class="dropdown-item" href="{{ route('account.edit') }}">Profil & QRIS</a></li>
                            @if(auth()->user()->is_admin)
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Panel admin</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li><form method="POST" action="{{ route('logout') }}">@csrf<button class="dropdown-item">Keluar</button></form></li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Masuk</a></li>
                    <li class="nav-item"><a class="btn btn-dark btn-sm px-3" href="{{ route('register') }}">Daftar</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4">
    @include('partials.flash')
    @yield('content')
</main>

<footer class="footer mt-5 py-4">
    <div class="container d-flex flex-wrap justify-content-between gap-2 small text-muted">
        <div><strong class="brand">Preloved<span>.</span>Pku</strong> — thrift & barang bekas antar mahasiswa Pekanbaru. Satu barang, satu pemilik.</div>
        <div>Proyek Kelompok 9</div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>

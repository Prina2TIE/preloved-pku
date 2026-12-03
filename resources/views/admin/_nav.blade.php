<ul class="nav nav-pills mb-4">
    @foreach(['admin.dashboard'=>'Ringkasan','admin.users'=>'Pengguna','admin.products'=>'Barang','admin.orders'=>'Pesanan'] as $r => $l)
        <li class="nav-item"><a class="nav-link {{ request()->routeIs($r) ? 'active bg-dark' : 'text-dark' }}" href="{{ route($r) }}">{{ $l }}</a></li>
    @endforeach
</ul>

@extends('layouts.app')
@section('title', 'Admin - Pengguna')
@section('content')
<h2 class="display mb-3">Pengguna</h2>@include('admin._nav')
<form class="mb-3 w-50"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama / email"></form>
<div class="box p-0 overflow-hidden"><table class="table align-middle mb-0"><thead class="table-light"><tr><th>Nama</th><th>Email</th><th>Kecamatan</th><th>Barang</th><th></th></tr></thead><tbody>
@foreach($users as $u)<tr><td>{{ $u->name }} @if($u->is_banned)<span class="badge text-bg-danger">Diblokir</span>@endif</td><td>{{ $u->email }}</td><td>{{ $u->kecamatan }}</td><td>{{ $u->products_count }}</td>
<td class="text-end"><form method="POST" action="{{ route('admin.users.ban', $u) }}">@csrf<button class="btn btn-sm btn-outline-{{ $u->is_banned ? 'success' : 'danger' }}">{{ $u->is_banned ? 'Buka blokir' : 'Blokir' }}</button></form></td></tr>@endforeach
</tbody></table></div><div class="mt-3">{{ $users->links() }}</div>
@endsection

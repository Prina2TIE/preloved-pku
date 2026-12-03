@extends('layouts.app')
@section('title', 'Chat')
@section('content')
<h2 class="display mb-3">Chat</h2>
<div class="box p-0 overflow-hidden">
@forelse($conversations as $c)
    @php $other = $c->other(auth()->user()); $last = $c->latestMessage;
         $unread = $c->messages()->whereNull('read_at')->where('sender_id', '!=', auth()->id())->where('type','!=','system')->count(); @endphp
    <a class="conv-item" href="{{ route('chat.show', $c) }}">
        <img src="{{ $c->product->cover_url }}" alt="">
        <div class="flex-grow-1 overflow-hidden">
            <div class="d-flex justify-content-between"><strong>{{ $other->name }}</strong><small class="text-muted">{{ $c->last_message_at?->diffForHumans() }}</small></div>
            <div class="small text-muted text-truncate">{{ $c->product->title }}</div>
            <div class="small text-truncate">{{ $last?->type==='offer' ? '💰 Tawaran Rp'.number_format($last->amount,0,',','.') : $last?->body }}</div>
        </div>
        @if($unread)<span class="badge rounded-pill bg-danger">{{ $unread }}</span>@endif
    </a>
@empty
    <div class="p-4 text-muted">Belum ada percakapan. Buka sebuah barang lalu tekan <strong>Chat & Nego</strong>.</div>
@endforelse
</div>
@endsection

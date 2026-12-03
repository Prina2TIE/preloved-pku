@php $isSeller = $me->id === $conversation->seller_id; @endphp
@foreach($messages as $m)
    @if($m->type === 'system')
        <div class="sys">{{ $m->body }}</div>
    @else
        @php $mine = $m->sender_id === $me->id; @endphp
        <div class="bubble {{ $mine ? 'me' : 'them' }} {{ $m->type === 'offer' ? 'offer' : '' }}">
            @if($m->type === 'offer')
                <div class="small opacity-75">{{ $mine ? 'Kamu menawar' : $m->sender->name.' menawar' }}</div>
                <div class="amt">@rp($m->amount)</div>
                @if($m->offer_status === 'pending')
                    @if(! $mine && $conversation->product->status === 'available')
                        <div class="d-flex gap-2 mt-2">
                            <form method="POST" action="{{ route('chat.respond', $m) }}">@csrf<input type="hidden" name="action" value="accept"><button class="btn btn-success btn-sm">Terima</button></form>
                            <form method="POST" action="{{ route('chat.respond', $m) }}">@csrf<input type="hidden" name="action" value="reject"><button class="btn btn-outline-danger btn-sm bg-white">Tolak</button></form>
                        </div>
                    @else<div class="small mt-1">⏳ Menunggu jawaban</div>@endif
                @else
                    <div class="small mt-1">{{ ['accepted' => '✅ Diterima', 'rejected' => '❌ Ditolak', 'expired' => '⌛ Kedaluwarsa'][$m->offer_status] ?? '' }}</div>
                @endif
            @else
                {!! nl2br(e($m->body)) !!}
            @endif
            <small>{{ $m->created_at->format('H:i') }}@if($mine && $m->read_at) · dibaca @endif</small>
        </div>
    @endif
@endforeach

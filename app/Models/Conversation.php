<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    protected $fillable = ['product_id', 'buyer_id', 'seller_id', 'agreed_price', 'last_message_at'];

    protected function casts(): array
    {
        return ['last_message_at' => 'datetime'];
    }

    public function product() { return $this->belongsTo(Product::class); }
    public function buyer() { return $this->belongsTo(User::class, 'buyer_id'); }
    public function seller() { return $this->belongsTo(User::class, 'seller_id'); }
    public function messages() { return $this->hasMany(Message::class); }
    public function latestMessage() { return $this->hasOne(Message::class)->latestOfMany(); }

    public function includes(User $u): bool
    {
        return in_array($u->id, [$this->buyer_id, $this->seller_id], true);
    }

    public function other(User $me): User
    {
        return $me->id === $this->buyer_id ? $this->seller : $this->buyer;
    }

    public function say(string $body, ?User $sender = null, string $type = 'text', ?int $amount = null): Message
    {
        $m = $this->messages()->create([
            'sender_id' => $sender?->id,
            'type' => $type,
            'body' => $body,
            'amount' => $amount,
            'offer_status' => $type === 'offer' ? 'pending' : null,
        ]);
        $this->update(['last_message_at' => now()]);
        return $m;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'phone', 'kecamatan', 'campus', 'bio',
        'qris_path', 'is_admin', 'is_banned',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'is_banned' => 'boolean',
        ];
    }

    public function products() { return $this->hasMany(Product::class); }
    public function wishlist() { return $this->belongsToMany(Product::class, 'wishlists')->withTimestamps(); }
    public function purchases() { return $this->hasMany(Order::class, 'buyer_id'); }
    public function sales() { return $this->hasMany(Order::class, 'seller_id'); }
    public function reviewsReceived() { return $this->hasMany(Review::class, 'seller_id'); }

    public function getQrisUrlAttribute(): ?string
    {
        if (! $this->qris_path) {
            return null;
        }
        return str_starts_with($this->qris_path, 'images/')
            ? asset($this->qris_path)
            : Storage::disk('public')->url($this->qris_path);
    }

    public function getInitialAttribute(): string
    {
        return mb_strtoupper(mb_substr($this->name, 0, 1));
    }

    public function getAvgRatingAttribute(): ?float
    {
        $avg = $this->reviewsReceived()->avg('rating');
        return $avg ? round($avg, 1) : null;
    }

    /** Jumlah pesan masuk yang belum dibaca. */
    public function unreadMessagesCount(): int
    {
        return Message::whereNull('read_at')
            ->where('sender_id', '!=', $this->id)
            ->where('type', '!=', 'system')
            ->whereHas('conversation', fn ($q) => $q->where('buyer_id', $this->id)->orWhere('seller_id', $this->id))
            ->count();
    }
}

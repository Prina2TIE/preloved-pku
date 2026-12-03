<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Order extends Model
{
    public const LABELS = [
        'pending_payment' => ['Menunggu pembayaran', 'warning'],
        'waiting_confirmation' => ['Menunggu konfirmasi penjual', 'info'],
        'confirmed' => ['Dikonfirmasi - siap serah terima', 'primary'],
        'completed' => ['Selesai', 'success'],
        'cancelled' => ['Dibatalkan', 'secondary'],
    ];

    protected $fillable = [
        'code', 'buyer_id', 'seller_id', 'product_id', 'price', 'payment_method',
        'status', 'proof_path', 'meeting_point', 'note', 'expires_at', 'completed_at',
    ];

    protected function casts(): array
    {
        return ['expires_at' => 'datetime', 'completed_at' => 'datetime'];
    }

    public function buyer() { return $this->belongsTo(User::class, 'buyer_id'); }
    public function seller() { return $this->belongsTo(User::class, 'seller_id'); }
    public function product() { return $this->belongsTo(Product::class); }
    public function review() { return $this->hasOne(Review::class); }

    public static function makeCode(): string
    {
        return 'PL-'.now()->format('ymd').'-'.Str::upper(Str::random(5));
    }

    public function getStatusLabelAttribute(): string { return self::LABELS[$this->status][0] ?? $this->status; }
    public function getStatusColorAttribute(): string { return self::LABELS[$this->status][1] ?? 'secondary'; }
    public function getProofUrlAttribute(): ?string
    {
        return $this->proof_path ? Storage::disk('public')->url($this->proof_path) : null;
    }

    public function isOpen(): bool
    {
        return in_array($this->status, ['pending_payment', 'waiting_confirmation', 'confirmed'], true);
    }

    /** Batalkan pesanan & kembalikan barang ke etalase. */
    public function cancel(): void
    {
        DB::transaction(function () {
            $this->update(['status' => 'cancelled']);
            $this->product()->where('status', 'reserved')->update(['status' => 'available']);
        });
    }

    /** Pesanan selesai -> barang resmi terjual. */
    public function complete(): void
    {
        DB::transaction(function () {
            $this->update(['status' => 'completed', 'completed_at' => now()]);
            $this->product()->update(['status' => 'sold']);
        });
    }

    /** Batalkan pesanan yang lewat batas waktu. Dipanggil scheduler dan juga saat etalase dibuka. */
    public static function releaseExpired(): int
    {
        $expired = self::whereIn('status', ['pending_payment', 'waiting_confirmation'])
            ->where('expires_at', '<', now())->get();
        $expired->each->cancel();
        return $expired->count();
    }
}

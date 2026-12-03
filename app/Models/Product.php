<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public const CONDITIONS = [
        'seperti_baru' => 'Seperti baru',
        'baik' => 'Baik',
        'cukup' => 'Cukup (ada minus)',
    ];

    protected $fillable = [
        'user_id', 'category_id', 'title', 'description', 'price', 'negotiable',
        'condition', 'size', 'brand', 'kecamatan', 'meeting_point', 'status', 'views',
    ];

    protected function casts(): array
    {
        return ['negotiable' => 'boolean'];
    }

    public function seller() { return $this->belongsTo(User::class, 'user_id'); }
    public function category() { return $this->belongsTo(Category::class); }
    public function images() { return $this->hasMany(ProductImage::class)->orderBy('position'); }
    public function orders() { return $this->hasMany(Order::class); }
    public function wishedBy() { return $this->belongsToMany(User::class, 'wishlists'); }

    public function getCoverUrlAttribute(): string
    {
        return $this->images->first()?->url ?? asset('images/placeholder/atasan.svg');
    }

    public function getConditionLabelAttribute(): string
    {
        return self::CONDITIONS[$this->condition] ?? $this->condition;
    }

    public function isAvailable(): bool { return $this->status === 'available'; }

    public function scopeListed(Builder $q): Builder
    {
        return $q->whereIn('status', ['available', 'reserved']);
    }

    public function scopeFilter(Builder $q, array $f): Builder
    {
        return $q
            ->when($f['q'] ?? null, fn ($q, $v) => $q->where(fn ($w) => $w
                ->where('title', 'like', "%$v%")->orWhere('brand', 'like', "%$v%")->orWhere('description', 'like', "%$v%")))
            ->when($f['category'] ?? null, fn ($q, $v) => $q->whereHas('category', fn ($c) => $c->where('slug', $v)))
            ->when($f['kecamatan'] ?? null, fn ($q, $v) => $q->where('kecamatan', $v))
            ->when($f['brand'] ?? null, fn ($q, $v) => $q->where('brand', $v))
            ->when($f['condition'] ?? null, fn ($q, $v) => $q->where('condition', $v))
            ->when($f['min'] ?? null, fn ($q, $v) => $q->where('price', '>=', (int) $v))
            ->when($f['max'] ?? null, fn ($q, $v) => $q->where('price', '<=', (int) $v))
            ->when(($f['nego'] ?? null) === '1', fn ($q) => $q->where('negotiable', true));
    }

    public function scopeSortBy(Builder $q, ?string $sort): Builder
    {
        return match ($sort) {
            'termurah' => $q->orderBy('price'),
            'termahal' => $q->orderByDesc('price'),
            'terpopuler' => $q->orderByDesc('views'),
            default => $q->latest(),
        };
    }
}

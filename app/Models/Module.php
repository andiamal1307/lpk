<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Module extends Model
{
    protected $fillable = [
        'category_id', 'title', 'slug', 'tag', 'badge', 'level',
        'icon', 'description', 'price', 'price_original',
        'duration_hours', 'video_count', 'student_count',
        'instructor_name', 'instructor_role',
        'rating', 'rating_count', 'thumbnail_gradient', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    protected static function booted(): void
    {
        static::creating(function (Module $m) {
            if (empty($m->slug)) {
                $m->slug = Str::slug($m->title);
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function getPriceFormattedAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function getPriceOriginalFormattedAttribute(): string
    {
        return 'Rp ' . number_format($this->price_original, 0, ',', '.');
    }

    public function getDiscountPercentAttribute(): int
    {
        if (!$this->price_original) return 0;
        return (int) round((1 - $this->price / $this->price_original) * 100);
    }
}

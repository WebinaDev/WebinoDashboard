<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductStory extends Model
{
    protected $fillable = [
        'tenant_id',
        'title',
        'media_url',
        'media_type',
        'slides',
        'product_id',
        'link_url',
        'sort_order',
        'is_active',
        'starts_at',
        'ends_at',
        'like_count',
        'comment_count',
    ];

    protected function casts(): array
    {
        return [
            'slides' => 'array',
            'sort_order' => 'integer',
            'like_count' => 'integer',
            'comment_count' => 'integer',
            'is_active' => 'boolean',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function likes(): HasMany
    {
        return $this->hasMany(ProductStoryLike::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(ProductStoryComment::class);
    }
}

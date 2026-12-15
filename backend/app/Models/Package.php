<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A merchant-built product bundle («پکیج»): a set of catalogue items sold together
 * with its own discount rule (none | percentage | fixed | total) and optional timer.
 */
class Package extends Model
{
    protected $fillable = [
        'tenant_id',
        'title',
        'slug',
        'desktop_image',
        'mobile_image',
        'header_image',
        'discount_type',
        'discount_value',
        'timer_ends_at',
        'cta_label',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'discount_value' => 'integer',
            'timer_ends_at' => 'datetime',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(PackageItem::class)->orderBy('id');
    }
}

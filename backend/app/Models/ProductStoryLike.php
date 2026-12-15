<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductStoryLike extends Model
{
    protected $fillable = ['tenant_id', 'product_story_id', 'user_id', 'visitor_key'];

    public function story(): BelongsTo
    {
        return $this->belongsTo(ProductStory::class, 'product_story_id');
    }
}

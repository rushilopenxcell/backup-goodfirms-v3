<?php

namespace App\Models;

use MongoDB\Laravel\Relations\BelongsTo;

class PopularComparison extends MongoApp
{
    protected $table = 'popular_comparisons';

    public function softwareCategory(): BelongsTo
    {
        return $this->belongsTo(SoftwareCategory::class, 'category', 'id');
    }
}

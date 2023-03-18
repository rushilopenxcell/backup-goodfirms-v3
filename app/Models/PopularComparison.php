<?php

namespace App\Models;

use Jenssegers\Mongodb\Relations\BelongsTo;

class PopularComparison extends MongoApp
{
    protected $collection = 'popular_comparisons';

    function softwareCategory(): BelongsTo
    {
        return $this->belongsTo(SoftwareCategory::class, 'category', '_id');
    }
}

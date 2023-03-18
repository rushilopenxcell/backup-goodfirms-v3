<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BlogType extends App
{
    public function getBlogType(): BelongsTo
    {
        return $this->belongsTo(Blog::class, 'id', 'blog_type_id');
    }
}

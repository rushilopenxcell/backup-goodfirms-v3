<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Topic extends App
{
    public function getTopic(): BelongsTo
    {
        return $this->belongsTo(Blog::class, 'id', 'blog_topic_id');
    }
}

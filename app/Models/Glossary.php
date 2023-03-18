<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Glossary extends App
{
    public function category(): BelongsTo
    {
        return $this->belongsTo(GlossaryCategory::class);
    }
}

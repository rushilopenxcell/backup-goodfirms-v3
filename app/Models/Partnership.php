<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;

class Partnership extends App
{
    protected function image(): Attribute
    {
        return Attribute::make(
            get: fn($value) => ($value == '') ? '' : asset_url('partnerships/' . rawurlencode($value), true),
        );
    }
}

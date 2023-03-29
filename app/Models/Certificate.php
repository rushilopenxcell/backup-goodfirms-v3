<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;

class Certificate extends App
{
    protected function image(): Attribute
    {
        return Attribute::make(
            get: fn($value) => ($value == '') ? '' : asset_url('certificates/' . rawurlencode($value), true),
        );
    }
}

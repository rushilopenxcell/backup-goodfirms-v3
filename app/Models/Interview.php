<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;

class Interview extends App
{
    protected function profilePic(): Attribute
    {
        return Attribute::make(
            get: fn($value) => ($value == '') ? '' : asset_url('interview/profile/original/' . rawurlencode($value), true),
        );
    }
}

<?php

namespace App\Models;

class Industry extends App
{

    function reviews()
    {
        return $this->hasMany(Review::class, 'interview_id');
    }
}

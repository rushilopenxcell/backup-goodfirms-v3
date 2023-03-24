<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;

class successStorySubscriptions extends App
{
    use Notifiable;

    const UPDATED_AT = null;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'email'
    ];
}

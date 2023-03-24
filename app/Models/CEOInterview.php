<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;

class CEOInterview extends App
{
    use Notifiable;

    protected $table = 'ceo_interviews';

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

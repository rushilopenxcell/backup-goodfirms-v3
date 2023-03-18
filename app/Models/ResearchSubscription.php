<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;

class ResearchSubscription extends App
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'email', 'ip_address', 'is_active'
    ];
}

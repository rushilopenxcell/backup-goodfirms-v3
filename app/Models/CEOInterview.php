<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class CEOInterview extends App
{
    use HasFactory;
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

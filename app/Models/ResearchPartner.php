<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;

class ResearchPartner extends App
{
    use Notifiable;

    const UPDATED_AT = null;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'email',
        'is_registered',
        'organization_type',
        'company_profile_id',
        'software_id',
        'name',
        'website',
        'alternate_email'
    ];
}

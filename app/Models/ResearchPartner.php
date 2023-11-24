<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;

/**
 * @property string|null company_profile_id
 * @property string|null software_id
 */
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
        'designation',
        'website',
        'alternate_email'
    ];

    public function getCompany()
    {
        return CompanyProfile::where('id', $this->company_profile_id)->first(['company_name', 'slug']);
    }

    public function getSoftware()
    {
            return Software::where('_id', $this->software_id)->first(['name', 'slug']);
    }
}

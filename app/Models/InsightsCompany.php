<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InsightsCompany extends App
{
    public function company(): BelongsTo
    {
        return $this->belongsTo(CompanyProfile::class, 'company_profile_id');
    }

    public static function getCompanyList(): array
    {
        $companies =  self::with(['company:id,slug,company_name,final_average_rating,company_pic,sponsor_type,website,total_reviews'])
            ->select( 'company_profile_id')
            ->inRandomOrder()
            ->limit(4)
            ->get();

        return $companies->transform(function ($company) {
            $company['company']['listing_logo'] = true;
            $company['company']['profile_url'] = route('company.profile', ['slug' => $company['company']['slug']]);
            return $company;
        })->filter()->toArray();
    }
}

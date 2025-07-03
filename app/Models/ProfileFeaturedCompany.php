<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProfileFeaturedCompany extends App
{
    public function company(): BelongsTo
    {
        return $this->belongsTo(CompanyProfile::class, 'company_profile_id');
    }

    public static function getCompanyList($categoryIds): array
    {
        $companies =  self::with(['company:id,slug,company_name,final_average_rating,company_pic,website,total_reviews'])
            ->select( 'company_profile_id')
            ->distinct('company_profile_id')
            ->whereIn('category_id', $categoryIds)
            ->limit(5)
            ->orderBy('special', 'desc')
            ->get();

        return $companies->transform(function ($profileFeaturedCompany) { // Renamed for clarity
            // Check if the 'company' relationship exists to prevent errors if it's null
            if ($profileFeaturedCompany->company) {
                // Access the 'company' relationship as an object
                $company = $profileFeaturedCompany->company;

                // Now you can directly add a new attribute to the company object
                // Note: 'listing_logo' will be a dynamic attribute on the Company model object
                $company->listing_logo = true;

                // Add profile_url as a dynamic attribute as well
                $company->profile_url = route('company.profile', ['slug' => $company->slug]);

                // Return the company object, which transform will then convert to an array implicitly
                return $company->toArray(); // Explicitly convert to array for the final output
            }
            return null; // Return null if company relationship is missing, so filter() removes it
        })->filter()->values()->toArray();
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class InsightsCompany extends App
{
    public function company(): BelongsTo
    {
        return $this->belongsTo(CompanyProfile::class, 'company_profile_id');
    }

    public static function getCompanyList($id=0,$type='software'): array
    {
        $companies = [];
        if($type === 'company' && !empty($id))
        {
            $query = DB::table('company_sponsor_categories')
                ->join('company_profiles', 'company_sponsor_categories.company_profile_id', '=', 'company_profiles.id')
                ->where('company_sponsor_categories.category_id', $id)
                ->select(
                    'company_profiles.id',
                    'company_profiles.slug',
                    'company_profiles.company_name',
                    'company_profiles.final_average_rating',
                    'company_profiles.company_pic',
                    'company_profiles.sponsor_type',
                    'company_profiles.website',
                    'company_profiles.total_reviews'
                )
                ->orderByDesc('company_sponsor_categories.is_sponsor')
                ->orderBy('company_sponsor_categories.rank', 'asc')
                ->orderBy('company_sponsor_categories.global', 'asc')
                ->limit(4);
            $companies = CompanyProfile::fromQuery($query->toSql(), $query->getBindings());

            // 2. Fill the gap if less than 4
            if ($companies->count() < 4) {
                $excludeIds = $companies->pluck('id')->toArray();
                $limit = 4 - $companies->count();

                $moreCompanies = self::with(['company:id,slug,company_name,final_average_rating,company_pic,sponsor_type,website,total_reviews'])
                    ->whereNotIn('company_profile_id', $excludeIds) // Ensure uniqueness
                    ->inRandomOrder()
                    ->limit($limit)
                    ->get()
                    ->pluck('company'); // Extract the nested company object to match the first query's structure

                $companies = $companies->concat($moreCompanies);
            }
            return $companies->map(function ($company) {
                    // Cast to array/object to ensure consistent access if mixing DB and Eloquent
                    $comp = (object) $company;

                    return [
                        'company' => [
                            'id'                   => $comp->id,
                            'slug'                 => $comp->slug, // Added slug as it's needed for the URL
                            'company_name'         => $comp->company_name,
                            'final_average_rating' => $comp->final_average_rating,
                            'company_pic'          => $comp->company_pic,
                            'sponsor_type'         => $comp->sponsor_type,
                            'website'              => $comp->website,
                            'total_reviews'        => $comp->total_reviews,
                            'listing_logo'         => $comp->listing_logo,
                            'profile_url'          => route('company.profile', ['slug' => $comp->slug]),
                        ]
                    ];
                })->toArray();
        }
        else
        {
            $companies = self::with(['company:id,slug,company_name,final_average_rating,company_pic,sponsor_type,website,total_reviews'])
                ->select('company_profile_id')
                ->inRandomOrder()
                ->limit(4)
                ->get();

            return $companies->transform(function ($company) {
                $company['company']['listing_logo'] = true;
                $company['company']['profile_url'] = route('company.profile', ['slug' => $company['company']['slug']]);
                return $company;
            })->filter()->toArray();
        }

//        if(sizeof($companies) < 4) {
//            $limit = 4 - sizeof($companies);
//            $moreCompanies = self::with(['company:id,slug,company_name,final_average_rating,company_pic,sponsor_type,website,total_reviews'])
//                ->select('company_profile_id')
//                ->inRandomOrder()
//                ->limit($limit)
//                ->get();
//        }

//        return $companies->transform(function ($company) {
//            $company['company']['listing_logo'] = true;
//            $company['company']['profile_url'] = route('company.profile', ['slug' => $company['company']['slug']]);
//            return $company;
//        })->filter()->toArray();
        //$companies = \App\Models\CompanyProfile::hydrate   ($companies->toArray());
        // 3. Transform the merged collection

    }
}

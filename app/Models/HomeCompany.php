<?php

namespace App\Models;

use App\Support\ArrayUtility;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Arr;
use Symfony\Component\VarDumper\VarDumper;

class HomeCompany extends App
{
    public function company(): BelongsTo
    {
        return $this->belongsTo(CompanyProfile::class, 'company_profile_id');
    }

    public static function getCompanyListByCategory(): array
    {
        $companies = self::with(['company:id,slug,company_name,total_reviews,final_average_rating,company_pic,sponsor_type,website'])
            ->whereNotIn('slug', [
                'web-hosting-companies',
                'ecommerce-development-companies',
                'list-blockchain-technology-companies',
            ])
            ->orderByRaw('FIELD(slug,"app-development") DESC, FIELD(slug,"top-software-development-companies") DESC, FIELD(slug,"top-website-development-companies") DESC, FIELD(slug,"artificial-intelligence") DESC, FIELD(slug,"top-digital-marketing-companies") DESC, FIELD(slug,"seo-agencies") DESC, FIELD(slug,"top-web-design-companies") DESC,  position asc')
            ->select('slug', 'company_profile_id')
            ->get()
            ->groupBy('slug');

        return $companies->map(function ($company) {

            return $company->map(function ($item) {

                if(isset($item->company)) {

                    $item->company->profile_url = route('company.profile', ['slug' => $item->company->slug]);
                    return $item->company->only(['id', 'slug', 'company_name', 'total_reviews', 'final_average_rating', 'listing_logo', 'profile_url','sponsor_type','website']);
                }

                return null;
            })->filter();

        })->filter()->toArray();
    }
}

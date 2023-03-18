<?php

namespace App\Models;

use App\Support\ArrayUtility;

class IndustryLocationUrl extends App
{
    public static function getSponsorCompanyUrls($sponsorCompaniesIds, $categoryId, $industryId): array
    {
        $sponsorCompanyUrls = IndustryLocationUrl::whereIn('company_profile_id', $sponsorCompaniesIds)
            ->where('category_id', $categoryId)
            ->where(function ($query) use ($industryId) {
                $query->where('industry_id', 0)
                    ->orWhere('industry_id', $industryId);
            })
            ->orderByRaw('industry_id asc,category_id desc')
            ->get(['company_profile_id', 'url', 'industry_id'])
            ->toArray();

        $sponsorCompanyUrls = ArrayUtility::combine($sponsorCompanyUrls, '{n}.company_profile_id', '{n}.url');

        return $sponsorCompanyUrls;
    }
}

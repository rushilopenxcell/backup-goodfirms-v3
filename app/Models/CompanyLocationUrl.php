<?php

namespace App\Models;

use App\Support\ArrayUtility;

class CompanyLocationUrl extends App
{
    public static function getSponsorCompanyUrls($sponsorCompaniesIds, $categoryId, $focusId, $parentFocusId = 0): array
    {
        if ($parentFocusId > 0) {

            $sponsorCompanyUrls = CompanyLocationUrl::whereIn('company_profile_id', $sponsorCompaniesIds)
                ->where('category_id', $categoryId)
                ->where(function ($query) use ($focusId, $parentFocusId) {
                    $query->where('focus_id', 0)
                        ->orWhere('focus_id', $focusId)
                        ->orWhere('focus_id', $parentFocusId);
                })
                ->orderByRaw('focus_id desc,category_id desc')
                ->get(['company_profile_id', 'url', 'focus_id'])
                ->toArray();

            $sponsorCompanyUrls = ArrayUtility::combine($sponsorCompanyUrls, '{n}.focus_id', '{n}.url', '{n}.company_profile_id');
            return $sponsorCompanyUrls;
        } else {

            $sponsorCompanyUrls = CompanyLocationUrl::whereIn('company_profile_id', $sponsorCompaniesIds)
                ->where('category_id', $categoryId)
                ->where(function ($query) use ($focusId) {
                    $query->where('focus_id', 0)
                        ->orWhere('focus_id', $focusId);
                })
                ->orderByRaw('focus_id desc,category_id desc')
                ->get(['company_profile_id', 'url', 'focus_id'])
                ->toArray();

            $sponsorCompanyUrls = ArrayUtility::combine($sponsorCompanyUrls, '{n}.focus_id', '{n}.url', '{n}.company_profile_id');
            return $sponsorCompanyUrls;
        }
    }
}

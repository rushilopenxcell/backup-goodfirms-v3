<?php

namespace App\Models;

use App\Support\ArrayUtility;

class CompanyLocationUrl extends App
{
    public function company()
    {
        return $this->belongsTo(CompanyProfile::class, 'company_profile_id');
    }
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
    public function focus()
    {
        return $this->belongsTo(Focus::class, 'focus_id');
    }

    public static function getSponsorCompanyUrls($sponsorCompaniesIds, $categoryId, $focusId, $parentFocusId = 0): array
    {
        if ($parentFocusId > 0) {

            $sponsorCompanyUrls = self::whereIn('company_profile_id', $sponsorCompaniesIds)
                ->where('category_id', $categoryId)
                ->where(function ($query) use ($focusId, $parentFocusId) {
                    $query->where('focus_id', 0)
                        ->orWhere('focus_id', $focusId)
                        ->orWhere('focus_id', $parentFocusId);
                })
                ->orderByRaw('focus_id desc,category_id desc')
                ->get(['company_profile_id', 'url', 'focus_id'])
                ->toArray();

            return ArrayUtility::combine($sponsorCompanyUrls, '{n}.focus_id', '{n}.url', '{n}.company_profile_id');
        }

        $sponsorCompanyUrls = self::whereIn('company_profile_id', $sponsorCompaniesIds)
            ->where('category_id', $categoryId)
            ->where(function ($query) use ($focusId) {
                $query->where('focus_id', 0)
                    ->orWhere('focus_id', $focusId);
            })
            ->orderByRaw('focus_id desc,category_id desc')
            ->get(['company_profile_id', 'url', 'focus_id'])
            ->toArray();

        return ArrayUtility::combine($sponsorCompanyUrls, '{n}.focus_id', '{n}.url', '{n}.company_profile_id');
    }

    public static function getCompanyLocationsUrls()
    {
        $companies = self::with(['company:id', 'category:id,slug'])
                    ->where('focus_id', 0)
                    ->whereIn('category_id', [1, 2, 3, 5, 6, 13, 18, 21, 35])
                    ->select('company_profile_id', 'category_id', 'url', 'focus_id')
                    ->get()
                    ->groupBy(function ($item) {
                        return $item->category->slug;
                    })
                    ->map(function ($items) {
                        return $items->pluck('url', 'company_profile_id');
                    })->toArray();

        $focuswiseCompanies = self::with('company:id','focus:id,slug',)
                    ->where('focus_id', 99)
                    ->select('company_profile_id', 'category_id', 'url', 'focus_id')
                    ->get()
                    ->groupBy(fn ($item) => $item->focus->slug)
                    ->map(fn ($items) => $items->pluck('url', 'company_profile_id'))
                    ->toArray();
        return [
            'companyFociZero' => $companies,
            'companyFoci' => $focuswiseCompanies,
        ];
    }
}

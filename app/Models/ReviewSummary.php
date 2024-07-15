<?php

namespace App\Models;

class ReviewSummary extends App
{
    public static function getSummary($companiesId = [], $categoryId = 0): array
    {
        return self::select(['company_profile_id','summary'])
            ->whereIn('company_profile_id', $companiesId)
            ->where('category_id', $categoryId)
            ->get()
            ->pluck('summary', 'company_profile_id')
            ->toArray();
    }
}

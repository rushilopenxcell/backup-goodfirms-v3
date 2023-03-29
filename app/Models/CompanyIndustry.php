<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompanyIndustry extends App
{
    public function industry(): BelongsTo
    {
        return $this->belongsTo(Industry::class, 'industry_id');
    }

    public static function getCompanyIndustryFocus(CompanyProfile $companyProfile): Collection
    {
        $industryFoci = $companyProfile
            ->company_industries()
            ->select(['percentage', 'industry_id'])
            ->orderByDesc('percentage')
            ->groupBy('industry_id')
            ->with('industry:id,name')
            ->get();

        $topIndustryFoci = $industryFoci->where('percentage', '>', 6);
        $otherIndustryFoci = $industryFoci->where('percentage', '<=', 6);

        if($topIndustryFoci->isNotEmpty()) {

            if($otherIndustryFoci->isNotEmpty()) {
                $otherFoci = (object) [
                    'percentage' => $otherIndustryFoci->sum('percentage'),
                    'industry' => (object)['name' => 'Other']
                ];

                $topIndustryFoci->push($otherFoci);
            }
        }

        return $topIndustryFoci;
    }

}

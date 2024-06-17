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

    public static function getCompanyIndustryFocusGraph(CompanyProfile $companyProfile)
    {
        $industryFoci = $companyProfile
            ->company_industries()
            ->select(['percentage', 'industry_id'])
            ->orderByDesc('percentage')
            ->groupBy('industry_id')
            ->with('industry:id,name')
            ->get();
        $focus = collect();
        if($industryFoci->isNotEmpty()) {
            $colors = [1 =>'#2BA5B2',2 =>'#2698BB',3 =>'#1C7DCE',4 =>'#1262E0',5 =>'#1C5CC7',6 =>'#2630A6',7 =>'#4426A6',8 =>'#2630A6',9 =>'#1C5CC7',10 =>'#1262E0',11 =>'#1C7DCE',12 =>'#2698BB',13 =>'#2BA5B2',14 =>'#2698BB',15 =>'#1C7DCE',16 =>'#1262E0',17 =>'#1C5CC7',18 =>'#2630A6',19 =>'#4426A6',20 =>'#2630A6',21 =>'#1C5CC7',22 =>'#1262E0',23 =>'#1C7DCE',24 =>'#2698BB',25 =>'#2BA5B2',26 =>'#2698BB',27 =>'#1C7DCE',28 =>'#1262E0',29 =>'#1C5CC7',30 =>'#2630A6',31 =>'#4426A6',32 =>'#2630A6',33 =>'#1C5CC7',34 =>'#1C7DCE',35 =>'#2698BB',36 =>'#2630A6',37 =>'#4426A6',38 =>'#2630A6',39 =>'#1C5CC7',40 =>'#1262E0',41 =>'#1C7DCE',42 =>'#2698BB'];
            $colorIndex=1;
            foreach ($industryFoci as $key => $focusElement)
            {
                $focus->push(['name'=>$focusElement->industry->name.' - '.$focusElement->percentage.'%','y'=>$focusElement->percentage,'color'=>$colors[$colorIndex]]);
                $colorIndex++;
            }
        }

        return $focus->sortByDesc('y');
    }

}

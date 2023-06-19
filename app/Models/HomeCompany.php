<?php

namespace App\Models;

use App\Support\ArrayUtility;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Arr;

class HomeCompany extends App
{
    public function company(): BelongsTo
    {
        return $this->belongsTo(CompanyProfile::class, 'company_profile_id');
    }

    public static function getCompanyListByCategory()
    {
        //dd('here');
        $returnData = HomeCompany::with(['company:id,slug,company_name,total_reviews,final_average_rating,company_pic'])->orderBy('slug')->orderBy('position','asc')->get(['slug','company_profile_id'])->groupBy('slug');
        return $returnData->map(function ($company, $key) {
            return $company->map(function ($company) {
                $company->company->profile_url =  route('company.profile', ['slug' => $company->company->slug]);
                return $company->company->only(['id','slug','company_name','total_reviews','final_average_rating','listing_logo','profile_url']);
            });
        })->toArray();
    }
}

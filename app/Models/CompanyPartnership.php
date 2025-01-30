<?php

namespace App\Models;

use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class CompanyPartnership extends App
{
    public static function getCompanyPartnerships(CompanyProfile|CompanyProfileModal|Builder|Model $companyProfile): Collection
    {
        $companyPartnerships = $companyProfile->company_partnerships()->pluck('partnership_id');

        if($companyPartnerships->isNotEmpty()) {
            return Partnership::select(['name', 'image'])
                ->whereIn('id', $companyPartnerships)
                ->get();
        }

        return collect();
    }
}

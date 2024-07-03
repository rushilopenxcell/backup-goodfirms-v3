<?php

namespace App\Models;

use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class CompanyCertificate extends App
{
    public static function getCompanyCertificates(CompanyProfile|CompanyProfileModal|Builder|Model $companyProfile): Collection
    {
        $companyCertificates = $companyProfile->company_certificates()->pluck('certificate_id');

        if($companyCertificates->isNotEmpty()) {
            return Certificate::select(['name', 'image'])
                ->whereIn('id', $companyCertificates)
                ->get();
        }

        return collect();
    }
}

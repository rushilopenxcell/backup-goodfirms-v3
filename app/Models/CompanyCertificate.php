<?php

namespace App\Models;

use Illuminate\Support\Collection;

class CompanyCertificate extends App
{
    public static function getCompanyCertificates(CompanyProfile $companyProfile): Collection
    {
        $companyCertificates = $companyProfile->company_certificates()->pluck('certificate_id');

        if($companyCertificates->isNotEmpty())
            return Certificate::select(['name', 'image'])
                ->whereIn('id', $companyCertificates)
                ->get();
        else
            return collect();
    }
}

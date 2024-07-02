<?php

namespace App\Models;

use Illuminate\Support\Collection;

class CompanyClient extends App
{
    public static function getCompanyClients(CompanyProfile $companyProfile): Collection
    {
        $focus = collect();
        $clientFocus = $companyProfile->company_clients()->first();
        if(!empty($clientFocus) && (($clientFocus->small + $clientFocus->midmarket + $clientFocus->enterprise) > 0)) {

            if ($clientFocus->enterprise > 0) {
                $focus->push((object)[
                    'name' => 'Large Business(&gt; $1B)',
                    'short_name' => 'Large Business',
                    'percentage' => $clientFocus->enterprise . '%'
                ]);
            }

            if ($clientFocus->midmarket > 0) {
                $focus->push((object)[
                    'name' => 'Medium Business($10M - $1B)',
                    'short_name' => 'Medium Business',
                    'percentage' => $clientFocus->midmarket . '%'
                ]);
            }

            if ($clientFocus->small > 0) {
                $focus->push((object)[
                    'name' => 'Small Business(&lt; $10M)',
                    'short_name' => 'Small Business',
                    'percentage' => $clientFocus->small . '%'
                ]);
            }
        }

        return $focus->sortByDesc('percentage');
    }

    public static function geCompanyClientFocusGraph(CompanyProfile|CompanyProfileModal $companyProfile): Collection
    {
        $focus = collect();
        $clientFocus = $companyProfile->company_clients()->first();
        if(!empty($clientFocus) && (($clientFocus->small + $clientFocus->midmarket + $clientFocus->enterprise) > 0)) {

            if ($clientFocus->enterprise > 0) {
                $focus->push([
                    'name' => 'Large Business(> $1B)' . ' - ' . $clientFocus->enterprise . '%',
                    'y' => $clientFocus->enterprise,
                    'color' => '#2630A6',
                ]);
            }

            if ($clientFocus->midmarket > 0) {
                $focus->push([
                    'name' => 'Medium Business($10M - $1B)' . ' - ' . $clientFocus->midmarket . '%',
                    'y' => $clientFocus->midmarket,
                    'color' => '#1262E0',
                ]);
            }

            if ($clientFocus->small > 0) {
                $focus->push([
                    'name' => 'Small Business(< $10M)' . ' - ' . $clientFocus->small . '%',
                    'y' => $clientFocus->small,
                    'color' => '#2BA5B2',
                ]);
            }
        }

        return $focus;
    }
}

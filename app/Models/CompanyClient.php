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
                    'color' => '#564A3A',
                ]);
            }

            if ($clientFocus->midmarket > 0) {
                $focus->push([
                    'name' => 'Medium Business($10M - $1B)' . ' - ' . $clientFocus->midmarket . '%',
                    'y' => $clientFocus->midmarket,
                    'color' => '#766346',
                ]);
            }

            if ($clientFocus->small > 0) {
                $focus->push([
                    'name' => 'Small Business(< $10M)' . ' - ' . $clientFocus->small . '%',
                    'y' => $clientFocus->small,
                    'color' => '#A58757',
                ]);
            }
        }

        return $focus;
    }

    public static function getListingCompanyClients(array $companyIds = []): array
    {
        if(!empty($companyIds)) {
            $companyClients = self::select([
                    'company_clients.company_profile_id',
                    'company_clients.enterprise as Large Business',
                    'company_clients.midmarket as Medium Business',
                    'company_clients.small as Small Business'
                ])
                ->whereIn('company_profile_id', $companyIds)
                ->get();

            if($companyClients->isNotEmpty()) {

                return array_reduce($companyClients->toArray(), static function($initial, $item) {

                    foreach(['Large Business', 'Medium Business', 'Small Business'] as $key) {
                        if ($item[$key] <= 0) {
                            unset($item[$key]);
                        }
                    }

                    $companyId = $item['company_profile_id'];
                    unset($item['company_profile_id']);

                    if(!array_key_exists($companyId, $initial)) {
                        $initial[$companyId] = $item;
                    }
                    return $initial;
                }, []);
            }

            return [];
        }

        return [];
    }
}

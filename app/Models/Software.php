<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;
use App\Support\SoftwareFilters;
use MongoDB\Laravel\Relations\HasOne;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class Software extends MongoApp
{
    protected $collection = 'softwares';

    /**
     * Get company's full profile picture url.
     * @return Attribute
     */
    protected function logo(): Attribute
    {
        return Attribute::make(
            get: static fn($value) => ($value === 'software.png' || $value === '') ? asset_url('software/general/software.png', true, true) : asset_url('software/general/' . rawurlencode($value), true, true),
        );
    }

    protected function listingLogo(): Attribute
    {
        return Attribute::make(
            get: static fn($value, $attributes) => (!isset($attributes['logo']) || ($attributes['logo'] === 'software.png' || $attributes['logo'] == '')) ? asset_url('software/small/software.png', true, true) : asset_url('software/small/' . rawurlencode($attributes['logo']), true, true),
        );
    }

    protected function website(): Attribute
    {
        return Attribute::make(
            get: static fn($value) => (!preg_match("~^(?:f|http|https)?://~i", $value)) ? '//' . $value : $value,
        );
    }

    protected function isVerified(): Attribute
    {
        return Attribute::make(
            get: static function ($value, $attributes) {

                if($attributes['is_featured'] === 1 || (isset($attributes['is_sponsored']) && $attributes['is_sponsored'] === true)) {
                    return ($attributes['total_reviews'] >= 1);
                }

                return ($attributes['total_reviews'] >= 3);
            }
        );
    }

    public function getReviewAttribute($review): array|null
    {
        if (!empty($review)) {
            if (isset($review['client_img']) && !empty($review['client_img'] && $review['client_img'] !== 'default.jpg')) {
                $review['client_img'] = asset_url('software/reviews/' . rawurlencode($review['client_img']), true);
            }
            else {
                $review['client_img'] = asset_url('assets/img/default-reviewer.svg', true);
            }
        }

        return $review;
    }

    public static function getLatestUpdatedRecord(SoftwareCategory|Builder|Model $category)
    {
        $updatedDate = $categoryUpdatedDate = '';
        $updated_date = self::where([
            'categories.type' => $category->slug,
            'is_active' => true
        ])->orderByDesc('updated')->first(['updated']);

        if (($updated_date->updated ?? null) instanceof Carbon) {
            $updatedDate = $updated_date?->updated->timestamp;
        }

        if (($updated_date->updated ?? null) instanceof Carbon) {
            $updatedDate = $updated_date?->updated->timestamp;
        }
        else {
            $updatedDate = $updated_date?->updated;
        }

        if (isset($category->updated) && $category->updated instanceof Carbon) {
            $categoryUpdatedDate = $category->updated->timestamp;
        }
        else {
            $categoryUpdatedDate = $category->updated;
        }

            if($updatedDate < $categoryUpdatedDate) {
                $updatedDate = $categoryUpdatedDate;
            }

            if($updatedDate < 1680498000) {
                $updatedDate = 1680498000;
            }

        return $updatedDate;

    }

    public function softwareUrl(): HasOne
    {
        return $this->hasOne(SoftwareUrl::class, 'software_id');
    }

    /**
     * @param Builder $query
     * @param $categorySlug
     * @return Builder
     */
    public function scopeListingOrderBy(Builder $query, $categorySlug): Builder
    {
//        if (request()?->has('sort_by')) {
//
//            if (request()?->query('sort_by') === 'rate') {
//                $query->orderByDesc('average')
//                    ->orderByDesc('total_reviews');
//            }
//            elseif (request()?->query('sort_by') === 'reviews') {
//                $query->orderByDesc('total_reviews');
//            }
//            else {
//                $query->orderByDesc($categorySlug);
//            }
//        } else {
//            $query->orderByDesc($categorySlug);
//        }
        $query->orderByDesc($categorySlug);

        return $query;
    }

    public function scopeFilterQuery(Builder $query, $categorySlug): Builder
    {
        return $query
            ->when(request()?->query('features'), function ($query) use ($categorySlug) {
                $filterFeaturesCondition = SoftwareFilters::getOptimizeSelectedFilters('features', $categorySlug);
                if (!empty($filterFeaturesCondition)) {
                    $query->whereIn('categories.options', $filterFeaturesCondition);
                }
            })
            ->when(request()?->query('pricing'), function ($query) {
                $filterPricingCondition = SoftwareFilters::getOptimizeSelectedFilters('pricing', null, true);
                if (!empty($filterPricingCondition)) {
                    $query->whereIn('Pricing Model', $filterPricingCondition);
                }
            })
            ->when(request()?->query('devices'), function ($query) {
                $filterDevicesCondition = SoftwareFilters::getOptimizeSelectedFilters('devices', null, true);
                if (!empty($filterDevicesCondition)) {
                    $query->whereIn('Devices Supported', $filterDevicesCondition);
                }
            })
            ->when(request()?->query('deployments'), function ($query) {
                $filterDeploymentsCondition = SoftwareFilters::getOptimizeSelectedFilters('deployments');
                if (!empty($filterDeploymentsCondition)) {
                    $query->whereIn('Deployment', $filterDeploymentsCondition);
                }
            })
            ->when(request()?->query('users'), function ($query) {
                $filterUsersCondition = SoftwareFilters::getOptimizeSelectedFilters('users', null, true);
                if (!empty($filterUsersCondition)) {
                    $query->whereIn('Users', $filterUsersCondition);
                }
            });
    }

    public function featuredReview(): HasOne
    {
        return $this->hasOne(SoftwareReview::class, 'str_software_id')->where('is_featured', 1);
    }

    public static function getIntegrateSoftware(LengthAwarePaginator|Collection $softwares): LengthAwarePaginator|Collection|array
    {
        $allInHouseSoftware = $allExternalSoftware = [];
        if($softwares->isNotEmpty()) {
            $supportedIntegration = [];
            foreach($softwares as $software) {
                if(!empty($software->integrate_software)) {
                    Arr::map($software->integrate_software, static function ($integrationSoftware, $index) use ($software, &$supportedIntegration) {
                        if(is_string($integrationSoftware)) {
                            $supportedIntegration[$software->id]['inhouse'][$index] = $integrationSoftware;
                        }
                        elseif (is_array($integrationSoftware)) {
                            if(!empty($integrationSoftware['future'])) {
                                $supportedIntegration[$software->id]['external'][$index] = $integrationSoftware['future'];
                            }
                        }
                    });
                }
            }

            if(!empty($supportedIntegration)) {
                $allInHouseSoftware = array_unique(data_get($supportedIntegration, '*.inhouse.*'));
                $allExternalSoftware = array_unique(data_get($supportedIntegration, '*.external.*'));
                if(!empty($allInHouseSoftware)) {
                    $allInHouseSoftware = self::whereIn('_id', $allInHouseSoftware)
                        ->select([
                            'name'
                        ])
                        ->where([
                            'is_active' => true
                        ])
                        ->get();
                }

                if(!empty($allExternalSoftware)) {
                    $allExternalSoftware = FutureSoftware::whereIn('_id', $allExternalSoftware)
                        ->select([
                            'name'
                        ])
                        ->get();
                }
            }

            foreach($softwares as $index => $software) {
                $allIntegrationSoftware = [];
                if (!empty($software->integrate_software)) {
                    foreach($software->integrate_software as $integrateSoftware) {
                        if(is_array($integrateSoftware)) {
                            if($allExternalSoftware->isNotEmpty()) {
                                if(!empty($integrateSoftware['future'])) {
                                    $filteredSoftware = $allExternalSoftware->where('_id', $integrateSoftware['future']);
                                } else {
                                    $filteredSoftware = collect();
                                }

                                if($filteredSoftware->isNotEmpty()) {
                                    foreach($filteredSoftware as $filtered) {
                                        $allIntegrationSoftware[] =$filtered->name;
                                    }
                                }
                            }
                        }
                        else {
                            if($allInHouseSoftware->isNotEmpty()) {
                                $filteredSoftware = $allInHouseSoftware->where('_id', $integrateSoftware);
                                if($filteredSoftware->isNotEmpty()) {
                                    foreach($filteredSoftware as $filtered) {
                                        $allIntegrationSoftware[] =$filtered->name;
                                    }
                                }
                            }
                        }
                    }
                }

                $softwares[$index]['integrate_software'] = $allIntegrationSoftware;
            }
        }

        return $softwares;
    }

    public static function getSoftwareListByCategory(): array
    {
        $normalSoftwareIds = config('global.static_software_url');
        //dd($normalSoftwareIds);
        $normalSoftwareIds = data_get($normalSoftwareIds, '*.list.*');

        $software = self::whereIn('_id',$normalSoftwareIds)
            ->get(['_id','slug','name','total_reviews','average'])->toArray();

        return Arr::mapWithKeys($software, function (array $item, int $key) {
            return [$item['_id'] => $item];
        });
    }
}

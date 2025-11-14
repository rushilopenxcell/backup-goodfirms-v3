<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Arr;
use App\Support\SoftwareFilters;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Relations\HasOne;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class Software extends MongoApp
{
    protected $table = 'softwares';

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
            get: static fn($value, $attributes) => (!isset($attributes['logo']) || ($attributes['logo'] === 'software.png' || $attributes['logo'] === '')) ? asset_url('software/small/software.png', true, true) : asset_url('software/small/' . rawurlencode($attributes['logo']), true, true),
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

    protected function interview(): Attribute
    {
        return Attribute::make(
            get: static function ($model, $attributes) {
                return self::getInterview($attributes['id']);
            }
        )->shouldCache();
    }

    protected function resources(): Attribute
    {
        return Attribute::make(
            get: static function ($model, $attributes) {
                return self::getResources($attributes['id']);
            }
        )->shouldCache();
    }

    protected function writeReview(): Attribute
    {
        return Attribute::make(
            get: static fn($value, $attributes) => isUserLoggedIn() ? route('software.reviewForm', ['softwareId' => $attributes['id']]) : route('writeReview', ['id' => $attributes['id']]),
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
                    $allInHouseSoftware = self::whereIn('id', $allInHouseSoftware)
                        ->select([
                            'name'
                        ])
                        ->where([
                            'is_active' => true
                        ])
                        ->get();
                }

                if(!empty($allExternalSoftware)) {
                    $allExternalSoftware = FutureSoftware::whereIn('id', $allExternalSoftware)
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
                                    $filteredSoftware = $allExternalSoftware->where('id', $integrateSoftware['future']);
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
                                $filteredSoftware = $allInHouseSoftware->where('id', $integrateSoftware);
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

    public static function getSoftwareListByCategory(): object
    {
//        $normalSoftwareIds = config('global.static_software_url');
//        $normalSoftwareIds = data_get($normalSoftwareIds, '*.list.*');
        $normalSoftwareIds = config('global.home_software_list');

        return self::whereIn('id',$normalSoftwareIds)
            ->get(['id','slug','name','total_reviews','average','pricing_plan','package','trial','trial_period','is_featured','is_sponsored','logo','listing_logo','website']);

//        return Arr::mapWithKeys($software, function (array $item, int $key) {
//             [$item['id'] => $item];
//        });
    }

    public static function getInterview(string $softwareId = '')
    {
        return SoftwareInterview::where('software_id', $softwareId)
            ->where('is_active', 1)
            ->first();
    }

    public static function getResources(string $softwareId = ''): \Illuminate\Database\Eloquent\Collection
    {
        return Resource::where('software_id', $softwareId)
            ->where('platform', 2)
            ->where('is_published', true)
            ->get();
    }

    protected function latestReviewCount(): Attribute
    {
        return Attribute::make(
            get: static function ($model, $attributes) {
                return SoftwareReview::where('software_id', new ObjectId($attributes['id']))
                    ->where('is_active', 1)
                    ->where('created', '>=',  now()->subMonths(6)->timestamp)
                    ->count();
            }
        )->shouldCache();
    }

    protected function whatUsersSay(): Attribute
    {
        return Attribute::make(
            get: static function ($model, $attributes) {
                return SoftwareReview::where('software_id', new ObjectId($attributes['id']))
                    ->where('is_active', 1)
                    ->orderBy('video')->orderBy('youtube_video_id')->orderByDesc('id')
                    ->limit(5)
                    ->get(['title','client_img','client_name','position','client_company_name','hidden_identity','user_id']);
            }
        )->shouldCache();
    }

    protected function reviewStrengthWeakness(): Attribute
    {
        return Attribute::make(
            get: static function ($value, $attributes) {
                return self::getReviewStrengthWeakness($attributes['id']);
            }
        )->shouldCache();
    }

    protected static function getReviewStrengthWeakness($softwareId): \Illuminate\Support\Collection
    {

        $reviews =SoftwareReview::where('software_id', new ObjectId($softwareId))
            ->where('is_active', 1)
            ->whereNotNull('strength')
            ->where('strength', '!=', '')
            ->whereNotNull('weakness')
            ->where('weakness', '!=', '')
            ->get(['strength', 'weakness']);

        $strength = $weakness = [];
        $strengthCount = $weaknessCount = 0;

        foreach ($reviews as $review) {
            // Process strengths
            if ($strengthCount < 3 && $review->strength) {
                $strengths = self::processReviewStrengthWeaknessField($review->strength);
                foreach ($strengths as $item) {
                    if ($strengthCount < 3 && $item !== '') {
                        $strength[] = $item;
                        $strengthCount++;
                    } else {
                        break;
                    }
                }
            }

            // Process weaknesses
            if ($weaknessCount < 3 && $review->weakness) {
                $weaknesses = self::processReviewStrengthWeaknessField($review->weakness);
                foreach ($weaknesses as $item ) {
                    if ($weaknessCount < 3 && $item !== '') {
                        $weakness[] = $item;
                        $weaknessCount++;
                    } else {
                        break;
                    }
                }
            }

            // Break early if limits are reached
            if ($strengthCount >= 3 && $weaknessCount >= 3) {
                break;
            }
        }

        return collect([
            'strength' => !empty($strength) ? collect($strength) : null,
            'weakness' => !empty($weakness) ? collect($weakness) : null,
        ])->filter();
    }

    /**
     * Helper function to process a review field, decoding JSON and cleaning HTML tags.
     */
    protected static function processReviewStrengthWeaknessField(string|array $field): array
    {
        try {
            if(!is_array($field)) {
                $decoded = json_decode($field, true, 512, JSON_THROW_ON_ERROR);
            }
            else
            {
                $decoded = $field;
            }
            $items = is_array($decoded) ? $decoded : [$field];
        } catch (\JsonException $e) {
            $items = [$field];
        }

        return array_map('strip_tags', $items);
    }

    public static function getScreenshotSummary($software): array
    {
        $referer = str_replace(url('/'), '', request()->headers->get('referer'));
        $parse_url_params = str_replace( '/', '', $referer);
        $previous_category_slug = '';
        if(!empty($parse_url_params)) {
            $previous_category_slug = $parse_url_params;
        }
        $is_previous_category_in_software = 0;

        $isActiveSoftwareMenuList = $softwareCategory =[];
        if (!empty($software['categories'])) {
            foreach ($software['categories'] as $sk => $val) {
                $softwareCategory[] = $val['type'];
                if($previous_category_slug === $val['type']) {
                    $is_previous_category_in_software = 1;
                }
            }
            $isActiveSoftwareMenuList = SoftwareMenu::whereIn('slug', $softwareCategory)->where('is_active',true)->pluck('slug')->toArray();
        }

        /* Show screenshot of category wise by last url visited */
        $previous_category_id = 0;
        if($is_previous_category_in_software === 1) {
            $fields = SoftwareCategory::where('slug',$previous_category_slug)->value('id');
            $previous_category_id = $fields;
        }

        $softwareSummary = $software['summary'];

        $softwareScreenshots = SoftwareScreenshot::where('software_id',(string)$software['id'])->where('type','general')->where('status','live')->orderBy('rank', 1)->orderBy('created', 1)->get()->toArray();
        if($previous_category_id !== 0) {

            $soft_screenshots = SoftwareScreenshot::where('software_id',(string)$software['id'])->where('type','category')->where('status','live')->where('category_id',$previous_category_id)->orderBy('rank', 1)->orderBy('created', 1)->get()->toArray();
            if( !empty($soft_screenshots) ) {
                $softwareScreenshots = $soft_screenshots;
            }

            if(!empty($software['category_summary'][$previous_category_id])) {
                $softwareSummary = $software['category_summary'][$previous_category_id];
            }
        }
        return ['isActiveSoftwareMenuList' => $isActiveSoftwareMenuList, 'softwareScreenshots' => $softwareScreenshots,'softwareSummary'=>$softwareSummary];
    }

    public static function integration(): Attribute
    {
        return Attribute::make(
            get: static function ($value, $attributes) {
                $inHouseIntegration = $externalIntegration = $allInHouseSoftware = $allExternalSoftware = [];

                if(!empty($attributes['integrate_software']))
                {
                    Arr::map($attributes['integrate_software'], static function ($integrationSoftware, $index) use ($attributes, &$inHouseIntegration,&$externalIntegration) {
                        if(is_string($integrationSoftware)) {
                            $inHouseIntegration[] = $integrationSoftware;
                        }
                        elseif (is_array($integrationSoftware)) {
                            if(!empty($integrationSoftware['future'])) {
                                $externalIntegration[] = $integrationSoftware['future'];
                            }
                        }
                    });

                    if(!empty($inHouseIntegration)) {
                        $allInHouseSoftware = self::whereIn('id', $inHouseIntegration)
                            ->select([
                                'name','slug'
                            ])
                            ->where([
                                'is_active' => true
                            ])
                            ->get();
                    }
                    if(!empty($inHouseIntegration) && empty($allInHouseSoftware->toArray()))
                    {
                        $allInHouseSoftware = [];
                    }

                    if(!empty($externalIntegration)) {
                        $allExternalSoftware = FutureSoftware::whereIn('id', $externalIntegration)
                            ->select([
                                'name'
                            ])
                            ->get();
                    }
                    return ['inHouse'=>$allInHouseSoftware,'external'=>$allExternalSoftware];
                }

                return null;
            }
        );

    }
}

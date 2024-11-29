<?php

namespace App\Models;

use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Casts\Attribute;
use JsonException;

class CompanyDetailProfile extends App
{
    protected $table = 'company_profiles';

    /**
     * Get company's full profile picture url.
     * @return Attribute
     */
    protected function companyPic(): Attribute
    {
        return Attribute::make(
            get: static fn($value) => ($value === 'service.png' || $value === '') ? asset_url('services/service.png', true) : asset_url('services/medium/' . rawurlencode($value), true),
        );
    }

    protected function website(): Attribute
    {
        return Attribute::make(
            get: static function ($website, $attributes) {

                if((isset($attributes['sponsor_type']) && $attributes['sponsor_type'] > 0) && (!empty($website) && empty(parse_url($website, PHP_URL_QUERY)))) {
                    return $website . '?utm_source=GoodFirms&utm_medium=referral';
                }

                return $website;
            }
        );
    }

    protected function isVerified(): Attribute
    {
        return Attribute::make(
            get: static function ($value, $attributes) {
                return (isset($attributes['sponsor_type']) && $attributes['sponsor_type'] > 0) || (isset($attributes['is_sponsered']) && $attributes['is_sponsered'] === 1) || (isset($attributes['total_reviews']) && $attributes['total_reviews'] >= 3);
            }
        );
    }

    protected function writeReview(): Attribute
    {
        return Attribute::make(
            get: static fn($value, $attributes) => isUserLoggedIn() ? route('company.review.add', ['companyId' => $attributes['id']]) : route('writeReview', ['id' => $attributes['id']]),
        );
    }

    protected function companySummary(): Attribute
    {
        return Attribute::make(
            get: static fn($companySummary) => get_short_company_summary($companySummary)
        );
    }

    protected function isReadMoreSummary(): Attribute
    {
        return Attribute::make(
            get: static fn($value, $attributes) => is_read_more_company_summary($attributes['company_summary'])
        );
    }

    protected function isReviewTabEnable(): Attribute
    {
        return Attribute::make(
            get: static function ($value, $attributes) {
                return ((isset($attributes['total_reviews']) && $attributes['total_reviews'] > 0)) ? $attributes['total_reviews'] : false;
            }
        );
    }

    protected function isPortfolioTabEnable(): Attribute
    {
        return Attribute::make(
            get: static function ($value, $attributes) {
                return (isset($attributes['total_portfolio']) && $attributes['total_portfolio'] > 0);
            }
        );
    }

    protected function certificates(): Attribute
    {
        return Attribute::make(
            get: static function ($model, $attributes) {
                return CompanyCertificate::getCompanyCertificates(new CompanyProfile($attributes));
            }
        );
    }

    protected function locations(): Attribute
    {
        return Attribute::make(
            get: static function ($model, $attributes) {
                return Location::getCompanyDetailLocations(new CompanyProfile($attributes));
            }
        );
    }

    protected function newKeyClients(): Attribute
    {
        return Attribute::make(
            get: static function ($model, $attributes) {
                $keyClients = [];
                if (!empty($attributes['new_key_clients'])) {

                    try {
                        $decodedClients = json_decode($attributes['new_key_clients'], true, 512, JSON_THROW_ON_ERROR) ?? [];
                        $keyClients = array_map(
                            static fn($item) => $item['value'],
                            array_filter($decodedClients, static fn($item) => !empty($item['value']))
                        );
                    } catch (JsonException) {
                    }
                }

                return collect($keyClients);
            }
        );
    }

    protected static function serviceFocus(): Attribute
    {
        return Attribute::make(
            get: static function ($model, $attributes) {
                return self::getServiceGraphData($attributes['id']);
            }
        );
    }

    protected function industryFocus(): Attribute
    {
        return Attribute::make(
            get: static function ($model, $attributes) {
                return CompanyIndustry::getCompanyIndustryFocus(new CompanyProfile($attributes));
            }
        );
    }

    protected function clientFocus(): Attribute
    {
        return Attribute::make(
            get: static function ($model, $attributes) {
                return CompanyClient::getCompanyClients(new CompanyProfile($attributes));
            }
        );
    }

    protected function portfolio(): Attribute
    {
        return Attribute::make(
            get: static function ($model, $attributes) {
                return self::getCompanyPortfolioAndAnalytics($attributes['id']);
            }
        )->shouldCache();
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

    public static function getServiceGraphData(int $companyId = 0): Collection
    {
        $serviceFoci = [];
        $userFoci = UsersFocus::select([
                'categories.id',
                'categories.name',
                'users_foci.percentage'
            ])
            ->where('users_foci.company_profile_id', $companyId)
            ->where('users_foci.is_parent', 1)
            ->leftJoin('categories', 'categories.id', '=', 'category_id')
            ->orderByDesc('users_foci.percentage')
            ->get();

        if($userFoci->isNotEmpty()) {
            $serviceFoci = $userFoci->map(function ($item, $key) {
                $item['color'] = config('colors.' . $key, '#2BA5B2');
                //$item['url'] = 'javascript:';
                return $item;
            })->toArray();
            $serviceFoci = Arr::keyBy($serviceFoci, 'id');

            $foci = UsersFocus::select([
                    'foci.id',
                    'users_foci.category_id',
                    'foci.name',
                    'users_foci.percentage'
                ])->where('users_foci.company_profile_id', $companyId)
                ->where('users_foci.is_parent', 0)
                ->leftJoin('foci', 'foci.id', '=', 'focus_id')
                ->get();

            if($foci->isNotEmpty()) {

                $categoryFoci = $foci->mapToGroups(static function ($item) {
                    return [$item['category_id'] => $item];
                })->except([]);

                foreach ($categoryFoci as $categoryId => $fociGroup) {
                    foreach ($fociGroup as $index => $focus) {
                        if(array_key_exists($categoryId, $serviceFoci)) {
                            $focus['color'] = config('colors.' . $index, '#2BA5B2');
                            //$focus['url'] = 'javascript:';
                            $serviceFoci[$categoryId]['foci'][$index] = $focus->toArray();
                            unset($serviceFoci[$categoryId]['foci'][$index]['category_id']);
                            collect($serviceFoci[$categoryId]['foci'][$index]);
                        }
                    }
                }
            }
        }

        return collect($serviceFoci);
    }

    public static function getInterview(int $companyId = 0): Interview|null
    {
        return Interview::where('company_profile_id', $companyId)
            ->where('is_active', 1)
            ->first();
    }

    public static function getResources(int $companyId = 0): \Illuminate\Database\Eloquent\Collection
    {
        return Resource::where('company_id', $companyId)
            ->where('platform', 1)
            ->where('is_published', true)
            ->get();
    }

    public static function getCompanyPortfolioAndAnalytics(int $companyId = 0): Collection
    {
        $response = collect();
        $companyPortfolio = CompanyPortfolio::where('company_profile_id', $companyId)
            ->where('is_active', true)
            ->orderBy('position')
            ->orderBy('id', 'desc')
            ->with('portfolio_images')
            ->get();

        $response->put('companyPortfolio', $companyPortfolio);

        return $response;
    }
}

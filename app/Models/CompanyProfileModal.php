<?php

namespace App\Models;

use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use JsonException;

class CompanyProfileModal extends App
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

    protected function profile(): Attribute
    {
        return Attribute::make(
            get: static fn($value, $attributes) => (!empty($attributes['slug'])) ? route('company.profile', ['slug' => $attributes['slug']]) : '',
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

    protected function isReviewTabEnable(): Attribute
    {
        return Attribute::make(
            get: static function ($value, $attributes) {
                return ((isset($attributes['totalReviews']) && $attributes['totalReviews'] > 0)) ? $attributes['totalReviews'] : false;
            }
        );
    }

    protected function isPortfolioTabEnable(): Attribute
    {
        return Attribute::make(
            get: static function ($value, $attributes) {
                return (isset($attributes['totalPortfolios']) && $attributes['totalPortfolios'] > 0);
            }
        );
    }

    protected function visitWebsiteOrProfile(): Attribute
    {
        return Attribute::make(
            get: static function ($value, $attributes) {

                if(isset($attributes['sponsor_type']) && $attributes['sponsor_type'] > 0) {
                    if(!empty($attributes['website']) && empty(parse_url($attributes['website'], PHP_URL_QUERY))) {
                        return $attributes['website'] . '?utm_source=GoodFirms&utm_medium=referral';
                    }

                    return $attributes['website'];
                }

                if (!empty($attributes['slug'])) {
                    return route('company.profile', ['slug' => $attributes['slug']]);
                }

                return '';
            }
        );
    }

    public function userFoci(): HasMany
    {
        return $this->hasMany(UsersFocus::class, 'company_profile_id');
    }

    public function company_clients(): HasMany
    {
        return $this->hasMany(CompanyClient::class, 'company_profile_id');
    }

    public function company_industries(): HasMany
    {
        return $this->hasMany(CompanyIndustry::class, 'company_profile_id')
            ->where('industry_id', '>', 0);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'company_profile_id')->where('publish_status', 1);
    }

    public function companyPortfolios(): HasMany
    {
        return $this->hasMany(CompanyPortfolio::class, 'company_profile_id');
    }

    public static function getServicesAndFoci(CompanyProfileModal $company): array
    {
        $categoryFoci = [];
        $userFoci = $company->userFoci()->where('is_parent', 1)->with('category:id,name');
        $serviceFoci = $userFoci->orderByDesc('percentage')->get();
        $foci = $company->userFoci()->where('is_parent', 0)->with(['focus:id,name', 'category:id,name'])->get();

        if($foci->isNotEmpty()) {

            $allFoci = $foci->mapToGroups(static function ($item) {
                return [$item->category->id => $item];
            })->except(['']);

            foreach ($allFoci as $categoryId => $fociGroup) {
                foreach ($fociGroup as $index => $focus) {
                    $categoryFoci[$categoryId][] = [
                        'name' => $focus->focus->name . ' - ' . $focus->percentage . '%',
                        'y' => $focus->percentage,
                        'color' => config('colors.' . $index, '#2BA5B2')
                    ];
                }
            }
        }

        try {
            $categoryFocus = json_encode($categoryFoci, JSON_THROW_ON_ERROR | JSON_NUMERIC_CHECK);
        } catch (JsonException) {
            $categoryFocus = '[]';
        }

        return [
            $serviceFoci,
            $categoryFocus
        ];
    }

    public static function getCompanyInformationForModal(CompanyProfileModal|Builder|Model $company): CompanyProfileModal|Builder|Model
    {
        [$serviceFoci, $categoryFocus] = self::getServicesAndFoci($company);
        $companyClient = CompanyClient::geCompanyClientFocusGraph($company);
        $companyIndustries = CompanyIndustry::getCompanyIndustryFocusGraph($company);
        $totalReviews = $company->reviews()->count();
        $totalPortfolios = $company->companyPortfolios()->where('is_active', true)->count();

        $company->setAttribute('categoryFocus', $categoryFocus);
        $company->setAttribute('services', $serviceFoci);
        $company->setAttribute('clients', $companyClient);
        $company->setAttribute('industries', $companyIndustries);
        $company->setAttribute('totalReviews', $totalReviews);
        $company->setAttribute('totalPortfolios', $totalPortfolios);

        return $company;
    }
}

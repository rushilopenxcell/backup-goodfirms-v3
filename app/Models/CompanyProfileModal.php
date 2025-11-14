<?php

namespace App\Models;

use JsonException;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CompanyProfileModal extends App
{
    protected $table = 'company_profiles';

    protected $fillable = [
        'id'
    ];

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
                    return $website . '?utm_source=Goodfirms&utm_medium=referral';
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
                        return $attributes['website'] . '?utm_source=Goodfirms&utm_medium=referral';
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

    protected function getCompanySummaryAttribute($companySummary = ''): array|bool|string|null
    {
        return get_short_company_summary($companySummary);
    }

    protected function isReadMoreSummary(): Attribute
    {
        return Attribute::make(
            get: static function ($value, $attributes) {
                return is_read_more_company_summary($attributes['company_summary']);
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

    public function locations(): HasMany
    {
        return $this->hasMany(Location::class, 'company_profile_id')
            ->orderByRaw('FIELD(position,"1") DESC,FIELD(position,"2") DESC,FIELD(position,"3") DESC,FIELD(position,"4") DESC,FIELD(position,"0") DESC,id asc');
    }

    public function company_certificates(): HasMany
    {
        return $this->hasMany(CompanyCertificate::class, 'company_profile_id');
    }

    public static function getServicesAndFoci(CompanyProfileModal $company): array
    {
        $categoryFoci = [];
        $userFoci = $company->userFoci()->where('is_parent', 1)->with('category:id,name');
        $serviceFoci = $userFoci->orderByDesc('percentage')->get();
        $foci = $company->userFoci()->where('is_parent', 0)->where('users_foci.parent_focus_id', 0)->with(['focus:id,name', 'category:id,name'])->get();

        if($foci->isNotEmpty()) {

            $allFoci = $foci->mapToGroups(static function ($item) {
                return [$item->category->id => $item];
            })->except(['']);

            foreach ($allFoci as $categoryId => $fociGroup) {
                foreach ($fociGroup as $index => $focus) {
                    if(!empty($focus->focus)) {
                        $categoryFoci[$categoryId][] = [
                            'name' => $focus->focus->name . ' - ' . $focus->percentage . '%',
                            'y' => $focus->percentage,
                            'color' => config('colors.' . $index, '#A58757')
                        ];
                    }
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

    public static function getCompanyPortfolioAndAnalytics(CompanyProfileModal|Builder|Model $companyProfile): array
    {
        $projectAnalytics = [];
        $companyPortfolio = $companyProfile->companyPortfolios()
            ->where('is_active', true)
            ->orderBy('position')
            ->orderBy('id', 'desc')
            ->with('portfolio_images')
            ->get();

        if($companyPortfolio->isNotEmpty()) {

            $projectAnalyticsByGroups = [];
            $notDisclosed = $onGoing = $weeks1To25 = $weeks25To50 = $weeks50To100 = $weeks100plus = 0;
            $industries = Industry::all('id', 'name')->pluck('name', 'id')->toArray();

            foreach ($companyPortfolio as $portfolio) {

                if(isset($projectAnalyticsByGroups['industry'][$portfolio['industry']])) {
                    $projectAnalyticsByGroups['industry'][$portfolio['industry']] += 1;
                }
                else {
                    $projectAnalyticsByGroups['industry'][$portfolio['industry']] = 1;
                }

                if(isset($projectAnalyticsByGroups['cost'][$portfolio['cost']])) {
                    $projectAnalyticsByGroups['cost'][$portfolio['cost']] += 1;
                }
                else {
                    $projectAnalyticsByGroups['cost'][$portfolio['cost']] = 1;
                }

                $timeLine = $portfolio['time_line'];
                match (true) {
                    $timeLine === 0 => $onGoing++,
                    $timeLine === '100+' => $weeks100plus++,
                    is_numeric($timeLine) && $timeLine > 0 && $timeLine <= 25 => $weeks1To25++,
                    is_numeric($timeLine) && $timeLine > 25 && $timeLine <= 50 => $weeks25To50++,
                    is_numeric($timeLine) && $timeLine > 50 && $timeLine <= 100 => $weeks50To100++,
                    default => $notDisclosed++
                };
            }

            foreach ($projectAnalyticsByGroups as $pkey => $innerGroups)
            {
                if($pkey === 'industry')
                {
                    $colorIndex = 1;
                    foreach ($innerGroups as $groupKeyId => $count) {
                        $percentage = ($count * 100) / $companyPortfolio->count();
                        $percentage = number_format($percentage, 1, '.', '');
                        $projectAnalytics[$pkey][] = [
                            'name' => $industries[$groupKeyId] . ' - ' . $percentage . '%',
                            'y' => $percentage,
                            'color' => config('colors.' . $colorIndex, '#A58757')
                        ];
                        $colorIndex++;
                    }
                }
                else
                {
                    $colorIndex = 1;
                    foreach ($innerGroups as $groupKeyId => $count) {
                        $percentage = ($count * 100) / $companyPortfolio->count();
                        $percentage = number_format($percentage, 1, '.', '');
                        $projectAnalytics[$pkey][] = [
                            'name' => $groupKeyId . ' - ' . $percentage . '%',
                            'y' => $percentage,
                            'color' => config('colors.' . $colorIndex, '#A58757')
                        ];
                        $colorIndex++;
                    }
                }
            }

            if($notDisclosed > 0) {
                $percentage = ($notDisclosed * 100) / $companyPortfolio->count();
                $percentage = number_format($percentage, 1, '.', '');
                $projectAnalytics['timeline'][] = ['name' => 'Not Disclosed - ' . $percentage . '%', 'y' => $percentage, 'color' => config('colors.1', '#A58757')];
            }
            if($onGoing > 0) {
                $percentage = ($onGoing * 100) / $companyPortfolio->count();
                $percentage = number_format($percentage, 1, '.', '');
                $projectAnalytics['timeline'][] = ['name' => 'Ongoing - ' . $percentage . '%', 'y' => $percentage, 'color' => config('colors.2', '#967B52')];
            }
            if($weeks1To25 > 0) {
                $percentage = ($weeks1To25 * 100) / $companyPortfolio->count();
                $percentage = number_format($percentage, 1, '.', '');
                $projectAnalytics['timeline'][] = ['name' => '1 to 25 Weeks - ' . $percentage . '%', 'y' => $percentage, 'color' => config('colors.3', '#866F4C')];
            }
            if($weeks25To50 > 0) {
                $percentage = ($weeks25To50 * 100) / $companyPortfolio->count();
                $percentage = number_format($percentage, 1, '.', '');
                $projectAnalytics['timeline'][] = ['name' => '26 to 50 Weeks - ' . $percentage . '%', 'y' => $percentage, 'color' => config('colors.4', '#766346')];
            }
            if($weeks50To100 > 0) {
                $percentage = ($weeks50To100 * 100) / $companyPortfolio->count();
                $percentage = number_format($percentage, 1, '.', '');
                $projectAnalytics['timeline'][] = ['name' => '51 to 100 Weeks - ' . $percentage . '%', 'y' => $percentage, 'color' => config('colors.5', '#665640')];
            }
            if($weeks100plus > 0) {
                $percentage = ($weeks100plus * 100) / $companyPortfolio->count();
                $percentage = number_format($percentage, 1, '.', '');
                $projectAnalytics['timeline'][] = ['name' => '100+ Weeks - ' . $percentage . '%', 'y' => $percentage, 'color' => config('colors.6', '#564A3A')];
            }
        }

        if(!empty($projectAnalytics['industry'])) {
            $projectAnalytics['industry'] = array_values(Arr::sortDesc($projectAnalytics['industry'], static function (array $value) {
                return $value['y'];
            }));
            $projectAnalytics['top_industry'] = Str::before(Arr::get(Arr::first($projectAnalytics['industry']), 'name', ''), ' - ');
            $projectAnalytics['top_industry'] = 'The company has served the needs of several industries, with major focus on ' . $projectAnalytics['top_industry'] . '.';
        } else {
            $projectAnalytics['top_industry'] = '';
        }

        if(!empty($projectAnalytics['cost'])) {
            $projectAnalytics['cost'] = array_values(Arr::sortDesc($projectAnalytics['cost'], static function (array $value) {
                return $value['y'];
            }));
            $projectAnalytics['top_cost'] = Str::before(Arr::get(Arr::first($projectAnalytics['cost']), 'name', ''), ' - ');
            if(!empty($projectAnalytics['top_cost']) && $projectAnalytics['top_cost'] !== 'Not Disclosed') {
                $projectAnalytics['top_cost'] = 'According to Goodfirms the company has done maximum projects in the ' . $projectAnalytics['top_cost'] . ' price range.';
            } else {
                $projectAnalytics['top_cost'] = 'The company has adopted a policy to not disclose their cost on majority of their projects';
            }
        } else {
            $projectAnalytics['top_cost'] = '';
        }

        if(!empty($projectAnalytics['timeline'])) {
            $projectAnalytics['timeline'] = array_values(Arr::sortDesc($projectAnalytics['timeline'], static function (array $value) {
                return $value['y'];
            }));

            $projectAnalytics['top_timeline'] = Str::before(Arr::get(Arr::first($projectAnalytics['timeline']), 'name', ''), ' - ');
            if(!empty($projectAnalytics['top_timeline'])) {
                $projectAnalytics['top_timeline'] = 'The company’s average project completion time is ' . $projectAnalytics['top_timeline'] . ' as per Goodfirms data.';
            } else {
                $projectAnalytics['top_timeline'] = '';
            }
        } else {
            $projectAnalytics['top_timeline'] = '';
        }

        return [
            'keyClients' => CompanyProfile::getCompanyKeyClients($companyProfile),
            'companyPortfolio' => $companyPortfolio,
            'projectAnalytics' => $projectAnalytics
        ];
    }
}

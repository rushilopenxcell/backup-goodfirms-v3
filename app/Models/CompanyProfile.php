<?php

namespace App\Models;

use Illuminate\Support\Number;
use JsonException;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class CompanyProfile extends App
{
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
            get: static fn($value) => ($value === 'service.png' || $value === '') ? asset_url('services/service.png', true) : asset_url('services/general/' . rawurlencode($value), true),
        );
    }

    protected function listingLogo(): Attribute
    {
        return Attribute::make(
            get: static fn($value,$attributes) => ($attributes['company_pic'] === 'service.png' || $attributes['company_pic'] === '') ? asset_url('services/service.png', true) : asset_url('services/medium/' . rawurlencode($attributes['company_pic']), true),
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

    protected function finalAverageRating(): Attribute
    {
        return Attribute::make(
            get: static function ($value) {
                $truncated_float = floor($value * pow(10, 1)) / pow(10, 1);
                return (float) Number::format( $truncated_float,1);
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

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function user_foci(): HasMany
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

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'users_foci')->where('is_parent', 1);
    }

    public function average_review(): HasOne
    {
        return $this->hasOne(AverageReview::class);
    }

    public function companyAiTool()
    {
        return $this->hasMany(CompanyAiTool::class,'company_profile_id');
    }

    public function locations(): HasMany
    {
        return $this->hasMany(Location::class)
            ->orderByRaw('FIELD(position,"1") DESC,FIELD(position,"2") DESC,FIELD(position,"3") DESC,FIELD(position,"4") DESC,FIELD(position,"0") DESC,id asc');
    }

    public function average_review_categories(): HasMany
    {
        return $this->hasMany(AverageReviewCategory::class);
    }

    public function company_testimonials(): HasMany
    {
        return $this->hasMany(CompanyTestimonial::class);
    }

    public function company_certificates(): HasMany
    {
        return $this->hasMany(CompanyCertificate::class);
    }

    public function company_partnerships(): HasMany
    {
        return $this->hasMany(CompanyPartnership::class);
    }

    public function company_sponsor_categories(): HasMany
    {
        return $this->hasMany(CompanySponsorCategory::class);
    }

    public function company_custom_research_scores(): HasMany
    {
        return $this->hasMany(CompanyCustomResearchScore::class);
    }

    public function company_custom_ranks(): HasMany
    {
        return $this->hasMany(CompanyCustomRank::class);
    }

    public function company_research_ranks(): HasMany
    {
        return $this->hasMany(CompanyResearchRank::class);
    }

    public function company_portfolios(): HasMany
    {
        return $this->hasMany(CompanyPortfolio::class, 'company_profile_id');
    }

    public function interview(): HasOne
    {
        return $this->hasOne(Interview::class, 'company_profile_id')->where('is_active', 1);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'company_profile_id')->where('publish_status', 1);
    }

    public function video_reviews(): HasMany
    {
        return $this->reviews()->whereNotNull('video')->orWhereNotNull('youtube_video_id');
    }

    public function text_reviews(): HasMany
    {
        return $this->reviews()->whereNull('video')->whereNull('youtube_video_id');
    }

    public function featured_review(): Model|HasMany|null
    {
        return $this->text_reviews()->where('is_featured', 1);
    }

    public function non_featured_reviews(): HasMany
    {
        return $this->reviews()->where('is_featured', 0);
    }

    public function getCountries($countrySlug = ''): array
    {
        $locations = $this->locations;
        $countries = [];
        foreach ($locations as $location) {
            if ($location->country_name) {
                $countries[$location->country_name] = Country::getCountryNameByISO2($location->country_name);
            }
        }

        if ($countrySlug) {
            $temp = array($countrySlug => $countries[$countrySlug] ?? "");
            $diff = array_diff($countries, $temp);
            $slice = array_slice($diff, 0, 1);
            return array_merge($temp, $slice);
        }

        return array_slice($countries, 0, 2);
    }

    public static function getCompanyDetailInformation(CompanyProfile|Builder|Model $companyProfile): array
    {
        $certificates = CompanyCertificate::getCompanyCertificates($companyProfile);
        $locations = Location::getCompanyDetailLocations($companyProfile);
        $userFoci = $companyProfile->user_foci()->where('is_parent', 1)->with('category:id,name');
        $serviceFoci = $userFoci->orderByDesc('percentage')->get();
        $clientFocus = CompanyClient::getCompanyClients($companyProfile);
        $industryFoci = CompanyIndustry::getCompanyIndustryFocus($companyProfile);
        $interview = $companyProfile->interview ?? null;
        $keyClients = self::getCompanyKeyClients($companyProfile);
        $companyPortfolio = CompanyPortfolio::getCompanyPortfolio($companyProfile);
        $userFoci = $userFoci->groupBy('category_id')->get();
        $resources = Resource::where('company_id', $companyProfile->id)->where('platform', 1)->where('is_published', true)->get()->toArray();

        return [
            'certificates' => $certificates,
            'locations' => $locations,
            'serviceFoci' => $serviceFoci,
            'clientFocus' => $clientFocus,
            'industryFoci' => $industryFoci,
            'interview' => $interview,
            'keyClients' => $keyClients,
            'companyPortfolio' => $companyPortfolio,
            'userFoci' => $userFoci,
            'resources' => $resources
        ];
    }

    public static function getCompanyKeyClients(array|CompanyProfile|CompanyProfileModal $companyProfile): Collection
    {
        $keyClients = [];
        if (!empty($companyProfile['new_key_clients'])) {

            try {
                $decodedClients = json_decode($companyProfile['new_key_clients'], true, 512, JSON_THROW_ON_ERROR) ?? [];
                $keyClients = array_map(
                    static fn($item) => $item['value'],
                    array_filter($decodedClients, static fn($item) => !empty($item['value']))
                );
            } catch (JsonException) {
            }
        }

        return collect($keyClients);
    }

    public static function getCompanyMetaDetails(CompanyProfile|Builder|Model $companyProfile, $featuredReview, $nonFeaturedReviews): array
    {
        if (strlen($companyProfile->company_name . ' Reviews & Company Profile') <= 55) {
            $metaTitle = $companyProfile->company_name . ' Reviews & Company Profile | Goodfirms';
        }
        else {
            $metaTitle = $companyProfile->company_name . ' Reviews';
        }

        if (!$featuredReview && $nonFeaturedReviews->isEmpty()) {
            $metaDescription = 'Discover more about the ' . $companyProfile->company_name . ' company details with trusted reviews on Goodfirms.';
        }
        else {
            $metaDescription = 'Discover more about the ' . $companyProfile->company_name . ' company details with trusted reviews on Goodfirms. Read Reviews: \'' . ($featuredReview ? $featuredReview->conclusion : $nonFeaturedReviews[0]->conclusion) . '\' by ' . ($featuredReview ? $featuredReview->client_name : $nonFeaturedReviews[0]->client_name);
        }

        return [
            'metaTitle' => $metaTitle,
            'metaDescription' => $metaDescription
        ];
    }

    public static function getLatestCompanies():array
    {
        $companies = self::where('is_active',1)
            ->with(['locations' => function($q){
                // Query the name field in status table
                $q
                    ->select('company_profile_id', 'country_name','short_name')
                    ->where('is_primary', '=', 1)
                    ->leftJoin('countries', function ($join)  {
                        $join->on('countries.iso2', '=', 'locations.country_name');
                    }); // '=' is optional
            }])
            ->orderByDesc('created')
            ->limit(10)
            ->get([
                'id',
                'company_name',
                'slug',
                'tagline',
                'founded_year',
                'total_employees',
                'hourly_rate',
                'company_pic',
            ]);

        return $companies->transform(function ($company) {
            $company->listing_logo = true;
            $company->locations->transform(function ($location) use ($company) {
                $company->company_profile_id = $location->company_profile_id;
                $company->country = $location->short_name;
            });
            unset($company->locations);
            $company->profile_url = route('company.profile', ['slug' => $company->slug]);
            return $company;
        })->filter()->toArray();
    }
}

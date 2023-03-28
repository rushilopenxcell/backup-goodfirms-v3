<?php

namespace App\Models;

use App\Support\ServiceFilters;
use DOMElement;
use DOMDocument;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class CompanyProfile extends App
{
    /**
     * Get company's full profile picture url.
     * @return Attribute
     */
    protected function companyPic(): Attribute
    {
        return Attribute::make(
            get: fn($value) => ($value == 'service.png' || $value == '') ? asset_url('services/service.png', true) : asset_url('services/general/' . rawurlencode($value), true),
        );
    }

    protected function getCompanySummaryAttribute($companySummary = ''): array|bool|string|null
    {
        if (!empty($companySummary)) {

            $html = clean_html($companySummary);
            if (strlen(strip_tags($html)) > 480) {

                $dom = new DOMDocument();
                $dom->loadHTML('<?xml encoding="utf-8" ?>' . $html);
                $dom->preserveWhiteSpace = false;
                $nodes = $dom->getElementsByTagName('*');
                $firstTag = true;

                foreach ($nodes as $node) {

                    if ($node instanceof DomElement) {
                        if ($firstTag) {
                            if (!in_array($node->nodeName, ['html', 'body']))
                                $firstTag = false;
                        } else {
                            if ($node->parentNode instanceof DOMElement && $node->parentNode->nodeName == 'body')
                                $node->setAttribute('class', 'hide');
                        }
                    }
                }

                return extract_dom_html($dom);
            } else
                return $html;
        } else
            return '';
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
        return $this->hasMany(CompanyIndustry::class, 'company_profile_id');
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'users_foci')->where('is_parent', 1);
    }

    public function average_review(): HasOne
    {
        return $this->hasOne(AverageReview::class);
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

    public function company_sponsor_categories(): HasMany
    {
        return $this->hasMany(CompanySponsorCategory::class);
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
        return $this->hasOne(Interview::class, 'company_profile_id');
    }

    function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'company_profile_id')->where('publish_status', 1);
    }

    function video_reviews(): HasMany
    {
        return $this->reviews()->whereNotNull('video')->orWhereNotNull('youtube_video_id');
    }

    function text_reviews(): HasMany
    {
        return $this->reviews()->whereNull('video')->whereNull('youtube_video_id');
    }

    function featured_review(): Model|HasMany|null
    {
        return $this->text_reviews()->where('is_featured', 1)->first();
    }

    function non_featured_reviews(): HasMany
    {
        return $this->reviews()->where('is_featured', 0);
    }

    public function getCountries($countrySlug = ''): array
    {
        $locations = $this->locations;
        $countries = [];
        foreach ($locations as $location) {
            if ($location->country_name)
                $countries[$location->country_name] = Country::getCountryNameByISO2($location->country_name);
        }

        if ($countrySlug) {
            $temp = array($countrySlug => $countries[$countrySlug] ?? "");
            $diff = array_diff($countries, $temp);
            $slice = array_slice($diff, 0, 1);
            return array_merge($temp, $slice);
        } else
            return array_slice($countries, 0, 2);
    }

    public static function getCompanyDetailInformation(CompanyProfile $companyProfile): array
    {
        $locations = self::getCompanyLocations($companyProfile);
        $interview = $companyProfile->interview ?? null;
        $userFoci = $companyProfile->user_foci()->where('is_parent', 1)->with('category:id,name');
        $serviceFoci = $userFoci->orderByDesc('percentage')->get();
        $clientFocus = self::getCompanyClients($companyProfile);
        $industryFoci = $companyProfile->company_industries()->orderByDesc('percentage')->groupBy('industry_id')->with('industry:id,name')->get();
        $userFoci = $userFoci->groupBy('category_id')->get();
        $certificates = Certificate::whereIn('id', $companyProfile->company_certificates()->pluck('certificate_id'))->pluck('image');
        $industries = ServiceFilters::getServiceIndustries();
        $resources = Resource::where('company_id', $companyProfile->id)->where('platform', 1)->where('is_published', true)->get()->toArray();
        $companyPortfolios = $companyProfile->company_portfolios()->where('is_active', true)->orderBy('position', 'asc')->orderBy('id', 'desc')->with('portfolio_images')->get()->toArray();
        $keyClients = self::getCompanyKeyClients($companyProfile);

        return [
            'locations' => $locations,
            'interview' => $interview,
            'userFoci' => $userFoci,
            'serviceFoci' => $serviceFoci,
            'clientFocus' => $clientFocus,
            'industryFoci' => $industryFoci,
            'keyClients' => $keyClients,
            'certificates' => $certificates,
            'industries' => $industries,
            'resources' => $resources,
            'companyPortfolios' => $companyPortfolios
        ];
    }

    private static function getCompanyLocations(CompanyProfile $companyProfile): Collection
    {
        return $companyProfile->locations()
            ->where('country_name', '!=', '')
            ->where('street', '!=', '')
            ->with(['province', 'town'])
            ->get();
    }

    private static function getCompanyClients(CompanyProfile $companyProfile): \Illuminate\Support\Collection
    {
        $focus = collect();
        $clientFocus = $companyProfile->company_clients()->first();
        if((!is_null($clientFocus) && !empty($clientFocus)) && (($clientFocus->small + $clientFocus->midmarket + $clientFocus->enterprise) > 0)) {

            if ($clientFocus->enterprise > 0)
                $focus->push(collect([
                    'name' => 'Large Business(&gt; $1B)',
                    'short_name' => 'Large Business',
                    'percentage' => $clientFocus->enterprise
                ]));

            if ($clientFocus->midmarket > 0)
                $focus->push(collect([
                    'name' => 'Medium Business($10M - $1B)',
                    'short_name' => 'Medium Business',
                    'percentage' => $clientFocus->midmarket
                ]));

            if ($clientFocus->small > 0)
                $focus->push(collect([
                    'name' => 'Small Business(&lt; $10M)',
                    'short_name' => 'Small Business',
                    'percentage' => $clientFocus->small
                ]));
        }

        return $focus->sortByDesc('percentage');
    }

    private static function getCompanyKeyClients(CompanyProfile $companyProfile): array
    {
        $keyClients = [];
        if (isset($companyProfile->new_key_clients) && !empty($companyProfile->new_key_clients)) {

            $keyClients = array_map(function ($item) {
                return $item['value'];
            }, array_filter(json_decode($companyProfile->new_key_clients, true), function ($item) {
                return (!empty(array_filter($item)) && isset($item['value'])) ? $item['value'] : '';
            }));
        }

        return $keyClients;
    }

    public static function getCompanyMetaDetails(CompanyProfile $companyProfile, $featuredReview, $nonFeaturedReviews): array
    {
        if (strlen($companyProfile->company_name . ' Reviews & Company Profile') <= 55)
            $metaTitle = $companyProfile->company_name . ' Reviews & Company Profile | GoodFirms';
        else
            $metaTitle = $companyProfile->company_name . ' Reviews';

        if ($nonFeaturedReviews->isEmpty() && !$featuredReview)
            $metaDescription = 'Discover more about the ' . $companyProfile->company_name . ' company details with trusted reviews on GoodFirms.';
        else
            $metaDescription = 'Discover more about the ' . $companyProfile->company_name . ' company details with trusted reviews on GoodFirms. Read Reviews: \'' . ($featuredReview ? $featuredReview->conclusion : $nonFeaturedReviews[0]->conclusion) . '\' by ' . ($featuredReview ? $featuredReview->client_name : $nonFeaturedReviews[0]->client_name);

        return [
            'metaTitle' => $metaTitle,
            'metaDescription' => $metaDescription
        ];
    }
}

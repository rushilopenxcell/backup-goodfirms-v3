<?php

namespace App\Models;

use DOMElement;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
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

    protected function listingLogo(): Attribute
    {
        return Attribute::make(
            get: fn($value,$attributes) => ($attributes['company_pic'] == 'service.png' || $attributes['company_pic'] == '') ? asset_url('services/service.png', true) : asset_url('services/medium/' . rawurlencode($attributes['company_pic']), true),
        );
    }

    protected function getCompanySummaryAttribute($companySummary = ''): array|bool|string|null
    {
        if (!empty($companySummary)) {

            $html = clean_html($companySummary);
            if (strlen(strip_tags($html)) > 480) {

                $dom = get_dom_document($html);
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
        return $this->text_reviews()->where('is_featured', 1);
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

    public static function getAjaxCompanyDetailInformation(CompanyProfile|Builder|Model $companyProfile): array
    {
        $locations = Location::getCompanyDetailLocations($companyProfile);
        $userFoci = $companyProfile->user_foci()->where('is_parent', 1)->with('category:id,name');
        $serviceFoci = $userFoci->orderByDesc('percentage')->get();
        $foci = $companyProfile->user_foci()->where('is_parent', 0)->with(['focus:id,name', 'category:id,name'])->get();
        $reviews = $companyProfile->reviews()->with('categories:id,name')->orderBy('video')->orderBy('youtube_video_id')->orderByDesc('id')->paginate(5);
        $strengthWeaknessReviews = [];
        $ratingBreakdown = [];

        if($reviews->count() >= 3) {
            $strengthWeaknessReviews =  $companyProfile->reviews()->orderByDesc('strength')->orderByDesc('weakness')->get(['quality', 'reliability', 'ability','overall','strength','weakness']);
            $basePercentage = ($strengthWeaknessReviews->count() * 5);
            $ratingBreakdown['qualityRating'] = ($strengthWeaknessReviews->sum( 'quality' )*100)/$basePercentage;
            $ratingBreakdown['timingRating'] = ($strengthWeaknessReviews->sum( 'reliability' )*100)/$basePercentage;
            $ratingBreakdown['communicationRating'] = ($strengthWeaknessReviews->sum( 'ability' )*100)/$basePercentage;
            $ratingBreakdown['overallsRating'] = ($strengthWeaknessReviews->sum( 'overall' )*100)/$basePercentage;
        }

        $keyClients = self::getCompanyKeyClients($companyProfile);
        $companyPortfolio = CompanyPortfolio::getCompanyPortfolio($companyProfile);
        $industries = Industry::all('id', 'name')->pluck('name', 'id')->toArray();
        $companyClient = CompanyClient::geCompanyClientFocusGraph($companyProfile);
        $companyIndustries = CompanyIndustry::getCompanyIndustryFocusGraph($companyProfile);
        $projectAnalytics = [];
        $categoryFocus = [];
        $colors = [1 =>'#2BA5B2',2 =>'#2698BB',3 =>'#1C7DCE',4 =>'#1262E0',5 =>'#1C5CC7',6 =>'#2630A6',7 =>'#4426A6',8 =>'#2630A6',9 =>'#1C5CC7',10 =>'#1262E0',11 =>'#1C7DCE',12 =>'#2698BB',13 =>'#2BA5B2',14 =>'#2698BB',15 =>'#1C7DCE',16 =>'#1262E0',17 =>'#1C5CC7',18 =>'#2630A6',19 =>'#4426A6',20 =>'#2630A6',21 =>'#1C5CC7',22 =>'#1262E0',23 =>'#1C7DCE',24 =>'#2698BB',25 =>'#2BA5B2',26 =>'#2698BB',27 =>'#1C7DCE',28 =>'#1262E0',29 =>'#1C5CC7',30 =>'#2630A6',31 =>'#4426A6',32 =>'#2630A6',33 =>'#1C5CC7',34 =>'#1C7DCE',35 =>'#2698BB',36 =>'#2630A6',37 =>'#4426A6',38 =>'#2630A6',39 =>'#1C5CC7',40 =>'#1262E0',41 =>'#1C7DCE',42 =>'#2698BB'];

        if($companyPortfolio->isNotEmpty()) {

            $projectAnalyticsByGroups = [];
            $notDisclosed = $onGoing = $weeks1To25 = $weeks25To50 = $weeks50To100 = $weeks100plus = 0;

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

                if($portfolio['time_line'] === 'Not Disclosed') {
                    $notDisclosed++;
                }
                else if($portfolio['time_line'] === 0) {
                    $onGoing++;
                }
                else if($portfolio['time_line'] > 0 && $portfolio['time_line'] <= 25) {
                    $weeks1To25++;
                }
                else if($portfolio['time_line'] > 25 && $portfolio['time_line'] <= 50) {
                    $weeks25To50++;
                }
                else if($portfolio['time_line'] > 50 && $portfolio['time_line'] <= 100) {
                    $weeks50To100++;
                }
                else if($portfolio['time_line'] === '100+') {
                    $weeks100plus++;
                }
                else {
                    $notDisclosed++;
                }
            }

            foreach ($projectAnalyticsByGroups as $pkey => $innerGroups)
            {
                if($pkey === 'industry')
                {
                    $colorIndex = 1;
                    foreach ($innerGroups as $groupKeyId => $count) {
                        $percentage = ($count * 100) / $companyPortfolio->count();
                        $percentage = number_format($percentage, 1, '.', '');
                        $projectAnalytics[$pkey][] = ['name' => $industries[$groupKeyId] . ' - ' . $percentage . '%', 'y' => $percentage, 'color' => $colors[$colorIndex]];
                        $colorIndex++;
                    }
                }
                else
                {
                    $colorIndex = 1;
                    foreach ($innerGroups as $groupKeyId => $count) {
                        $percentage = ($count * 100) / $companyPortfolio->count();
                        $percentage = number_format($percentage, 1, '.', '');
                        $projectAnalytics[$pkey][] = ['name' => $groupKeyId . ' - ' . $percentage . '%', 'y' => $percentage, 'color' => $colors[$colorIndex]];
                        $colorIndex++;
                    }
                }
            }

            if($notDisclosed > 0) {
                $percentage = ($notDisclosed * 100) / $companyPortfolio->count();
                $percentage = number_format($percentage, 1, '.', '');
                $projectAnalytics['timeline'][] = ['name' => 'Not Disclosed - ' . $percentage . '%', 'y' => $percentage, 'color' => $colors[1]];
            }
            if($onGoing > 0) {
                $percentage = ($onGoing * 100) / $companyPortfolio->count();
                $percentage = number_format($percentage, 1, '.', '');
                $projectAnalytics['timeline'][] = ['name' => 'Ongoing - ' . $percentage . '%', 'y' => $percentage, 'color' => $colors[2]];
            }
            if($weeks1To25 > 0) {
                $percentage = ($weeks1To25 * 100) / $companyPortfolio->count();
                $percentage = number_format($percentage, 1, '.', '');
                $projectAnalytics['timeline'][] = ['name' => '1 to 25 Weeks - ' . $percentage . '%', 'y' => $percentage, 'color' => $colors[3]];
            }
            if($weeks25To50 > 0) {
                $percentage = ($weeks25To50 * 100) / $companyPortfolio->count();
                $percentage = number_format($percentage, 1, '.', '');
                $projectAnalytics['timeline'][] = ['name' => '26 to 50 Weeks - ' . $percentage . '%', 'y' => $percentage, 'color' => $colors[4]];
            }
            if($weeks50To100 > 0) {
                $percentage = ($weeks50To100 * 100) / $companyPortfolio->count();
                $percentage = number_format($percentage, 1, '.', '');
                $projectAnalytics['timeline'][] = ['name' => '51 to 100 Weeks - ' . $percentage . '%', 'y' => $percentage, 'color' => $colors[5]];
            }
            if($weeks100plus > 0) {
                $percentage = ($weeks100plus * 100) / $companyPortfolio->count();
                $percentage = number_format($percentage, 1, '.', '');
                $projectAnalytics['timeline'][] = ['name' => '100+ Weeks - ' . $percentage . '%', 'y' => $percentage, 'color' => $colors[6]];
            }
        }

        if($foci->isNotEmpty()) {
            $allFoci = $foci->mapToGroups(function ($item) {
                return [$item->category->id => $item];
            })->except(['']);

            foreach ($allFoci as $categoryId => $fociGroup)
            {
                $colorIndex=1;
                foreach ($fociGroup as $focus)
                {
                    $categoryFocus[$categoryId][] = [
                        'name' => $focus->focus->name . ' - ' . $focus->percentage . '%',
                        'y' => $focus->percentage,
                        'color' => $colors[$colorIndex]];
                    $colorIndex++;
                }
            }
        }

        if($foci->isNotEmpty()) {
            $foci = $foci->mapToGroups(function ($item) {
                if($item->percentage >= 15 && (!is_null($item->category) && !is_null($item->focus))) {
                    return [$item->category->name => $item->focus->name];
                }
                return [];
            })->except(['']);
        }

        try {
            $categoryFocus = json_encode($categoryFocus, JSON_THROW_ON_ERROR | JSON_NUMERIC_CHECK);
        } catch (Exception) {
            $categoryFocus = '';
        }

        return [
            'locations' => $locations,
            'serviceFoci' => $serviceFoci,
            'reviews' => $reviews,
            'keyClients' => $keyClients,
            'foci' => $foci,
            'categoryFocus' => $categoryFocus,
            'companyPortfolio' => $companyPortfolio,
            'companyClient' => $companyClient,
            'companyIndustries' => $companyIndustries,
            'strengthWeaknessReviews' =>$strengthWeaknessReviews,
            'ratingBreakdown'=>$ratingBreakdown,
            'projectAnalytics'=>$projectAnalytics,
        ];
    }

    private static function getCompanyKeyClients(CompanyProfile $companyProfile): Collection
    {
        $keyClients = [];
        if (isset($companyProfile->new_key_clients) && !empty($companyProfile->new_key_clients)) {

            $keyClients = array_map(function ($item) {
                return $item['value'];
            }, array_filter(!empty(json_decode($companyProfile->new_key_clients, true)) ? json_decode($companyProfile->new_key_clients, true) : [], function ($item) {
                return (!empty(array_filter($item)) && isset($item['value'])) ? $item['value'] : '';
            }));
        }

        return collect($keyClients);
    }

    public static function getCompanyMetaDetails(CompanyProfile|Builder|Model $companyProfile, $featuredReview, $nonFeaturedReviews): array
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

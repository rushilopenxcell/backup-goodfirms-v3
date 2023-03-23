<?php

namespace App\Models;

use DOMElement;
use DOMDocument;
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
        $html = preg_replace('/(<[^>]+)/i', '$1', $companySummary);
        $html = preg_replace('/(<[^>]+) style=".*?"/i', '$1', $html);
        $html = preg_replace('/(<[^>]+) class=".*?"/i', '$1', $html);
        $html = preg_replace('/(<[^>]+) id=".*?"/i', '$1', $html);
        $html = preg_replace("/<body.*?>(.*)?<\/body>/im","$1", $html);
        $html = preg_replace("/<p[^>]*>(?:\s|&nbsp;)*<\/p>/", '', $html);
        $html = str_replace( array( '<body>', '</body>' ), '', $html );

        if( strlen( strip_tags( $html ) ) > 480 ) {

            $dom = new DOMDocument();
            $dom->loadHTML($html);
            $dom->preserveWhiteSpace = false;
            $nodes = $dom->getElementsByTagName('*');
            $firstTag = true;

            foreach ($nodes as $node) {

                if ($node instanceof DomElement) {
                    if ($firstTag) {
                        if (!in_array($node->nodeName, ['html', 'body']))
                            $firstTag = false;
                    } else
                        $node->setAttribute('class', 'hide');
                }
            }

            return extract_dom_html($dom);
        } else
            return $html;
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
}

<?php

namespace App\Models;

use DOMDocument;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class CompanyPortfolio extends App
{
    protected function getDetailDescriptionAttribute(): string
    {
        if (isset($this->description) && !empty($this->description)) {

            $dom = new DOMDocument();
            $internalErrors = libxml_use_internal_errors(true);
            $dom->loadHTML('<?xml encoding="utf-8" ?>' . clean_html($this->description));
            libxml_use_internal_errors($internalErrors);
            $dom->preserveWhiteSpace = false;
            return extract_dom_html($dom);
        } else
            return '';
    }

    protected function getLinksAttribute(): \Illuminate\Support\Collection
    {
        if (isset($this->link) && !empty($this->link) && Str::isJson($this->link)) {

            $portfolioLinks = collect();
            $links = array_reverse((array)json_decode($this->link, true));

            foreach ($links as $index => $link) {

                $portfolioLinks->push((object) [
                    'url' => $link,
                    'label' => ( $index == 'Website' ) ? 'Web App' : ( ( $index == 'Android' ) ? 'Play Store' : ( ( $index == 'iPhone' ) ? 'App Store' : '' ) ),
                    'class' => ( $index == 'Website' ) ? 'web-app-btn' : ( ( $index == 'Android' ) ? 'play-store-btn' : ( ( $index == 'iPhone' ) ? 'app-store-btn' : '' ) )
                ]);
            }

            return $portfolioLinks;
        } else
            return collect();
    }

    function company_profile(): BelongsTo
    {
        return $this->belongsTo(CompanyProfile::class, 'company_profile_id');
    }

    function portfolio_images(): HasMany
    {
        return $this->hasMany(PortfolioImage::class, 'company_portfolio_id');
    }

    public static function getCompanyPortfolio(CompanyProfile $companyProfile): Collection
    {
        return $companyProfile->company_portfolios()
            ->where('is_active', true)
            ->orderBy('position', 'asc')
            ->orderBy('id', 'desc')
            ->with('portfolio_images')
            ->get();
    }
}

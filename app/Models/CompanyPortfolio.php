<?php

namespace App\Models;

use JsonException;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompanyPortfolio extends App
{
    protected function getDetailDescriptionAttribute(): string
    {
        if (!empty($this->description)) {
            return extract_dom_html(get_dom_document(clean_html($this->description)));
        }

        return '';
    }

    protected function getLinksAttribute(): \Illuminate\Support\Collection
    {
        if (!empty($this->link) && Str::isJson($this->link)) {

            $portfolioLinks = collect();
            try {
                $links = array_reverse((array)json_decode($this->link, true, 512, JSON_THROW_ON_ERROR));
            } catch (JsonException) {
                $links = [];
            }

            foreach ($links as $index => $link) {

                $portfolioLinks->push((object) [
                    'url' => $link,
                    'label' => ( $index === 'Website' ) ? 'Web App' : ( ( $index === 'Android' ) ? 'Play Store' : ( ( $index === 'iPhone' ) ? 'App Store' : '' ) ),
                    'class' => ( $index === 'Website' ) ? 'web-app-btn' : ( ( $index === 'Android' ) ? 'play-store-btn' : ( ( $index === 'iPhone' ) ? 'app-store-btn' : '' ) )
                ]);
            }

            return $portfolioLinks;
        }

        return collect();
    }

    public function company_profile(): BelongsTo
    {
        return $this->belongsTo(CompanyProfile::class, 'company_profile_id');
    }

    public function portfolio_images(): HasMany
    {
        return $this->hasMany(PortfolioImage::class, 'company_portfolio_id');
    }

    public static function getCompanyPortfolio(CompanyProfile|CompanyProfileModal|Builder|Model $companyProfile): Collection
    {
        return $companyProfile->company_portfolios()
            ->where('is_active', true)
            ->orderBy('position')
            ->orderBy('id', 'desc')
            ->with('portfolio_images')
            ->get();
    }
}

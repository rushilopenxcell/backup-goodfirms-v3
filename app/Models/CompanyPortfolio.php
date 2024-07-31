<?php

namespace App\Models;

use Illuminate\Support\Arr;
use JsonException;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Symfony\Component\VarDumper\VarDumper;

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

    public static function getListingCompanyPortfolioAndAnalytics(array $companyProfileIds = []): array
    {
        $projectAnalytics = [];
        $companyPortfolios = self::select([
                'company_profile_id',
                'title',
                'time_line',
                'cost',
                'industry',
                'thumbnail'
            ])
            ->whereIn('company_profile_id', $companyProfileIds)
            ->where('is_active', true)
            ->orderBy('position')
            ->orderBy('id', 'desc')
            ->get();

        if($companyPortfolios->isNotEmpty()) {

            $industryIds = $companyPortfolios->pluck('industry')->unique();
            $industries = Industry::select(['id', 'name'])
                ->whereIn('id', $industryIds)
                ->pluck('name', 'id')
                ->toArray();

            $companyPortfolios = $companyPortfolios->groupBy('company_profile_id');

            foreach($companyPortfolios as $companyId => $companyPortfolio) {

                $projectAnalyticsByGroups = [];
                $notDisclosed = $onGoing = $weeks1To25 = $weeks25To50 = $weeks50To100 = $weeks100plus = 0;
                $projectAnalytics[$companyId]['total_portfolio'] = $companyPortfolio->count();
                $portfolio = $companyPortfolio->take(6)->map(function ($item) {
                    return [
                        'title' => $item->title,
                        'thumbnail' => asset_url($item->company_profile_id . '/thumb/' . $item->thumbnail, true),
                    ];
                });
                $projectAnalytics[$companyId]['items'] = $portfolio->toArray();

                foreach($companyPortfolio as $portfolio) {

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
                        $timeLine === '100+' || (is_numeric($timeLine) && $timeLine > 100) => $weeks100plus++,
                        is_numeric($timeLine) && $timeLine > 0 && $timeLine <= 25 => $weeks1To25++,
                        is_numeric($timeLine) && $timeLine > 25 && $timeLine <= 50 => $weeks25To50++,
                        is_numeric($timeLine) && $timeLine > 50 && $timeLine <= 100 => $weeks50To100++,
                        default => $notDisclosed++
                    };
                }

                foreach ($projectAnalyticsByGroups as $index => $innerGroups)
                {
                    if($index === 'industry')
                    {
                        foreach ($innerGroups as $groupKeyId => $count) {
                            $percentage = ($count * 100) / $projectAnalytics[$companyId]['total_portfolio'];
                            $percentage = number_format($percentage, 1, '.', '');
                            $projectAnalytics[$companyId][$index][] = [
                                'name' => $industries[$groupKeyId] . ' - ' . $percentage . '%',
                                'percentage' => $percentage
                            ];
                        }
                    }
                    else
                    {
                        foreach ($innerGroups as $groupKeyId => $count) {
                            $percentage = ($count * 100) / $projectAnalytics[$companyId]['total_portfolio'];
                            $percentage = number_format($percentage, 1, '.', '');
                            $projectAnalytics[$companyId][$index][] = [
                                'name' => $groupKeyId . ' - ' . $percentage . '%',
                                'percentage' => $percentage
                            ];
                        }
                    }
                }

                if($notDisclosed > 0) {
                    $percentage = ($notDisclosed * 100) / $companyPortfolio->count();
                    $percentage = number_format($percentage, 1, '.', '');
                    $projectAnalytics[$companyId]['timeline'][] = ['name' => 'Not Disclosed - ' . $percentage . '%', 'percentage' => $percentage];
                }
                if($onGoing > 0) {
                    $percentage = ($onGoing * 100) / $companyPortfolio->count();
                    $percentage = number_format($percentage, 1, '.', '');
                    $projectAnalytics[$companyId]['timeline'][] = ['name' => 'Ongoing - ' . $percentage . '%', 'percentage' => $percentage];
                }
                if($weeks1To25 > 0) {
                    $percentage = ($weeks1To25 * 100) / $companyPortfolio->count();
                    $percentage = number_format($percentage, 1, '.', '');
                    $projectAnalytics[$companyId]['timeline'][] = ['name' => '1 to 25 Weeks - ' . $percentage . '%', 'percentage' => $percentage];
                }
                if($weeks25To50 > 0) {
                    $percentage = ($weeks25To50 * 100) / $companyPortfolio->count();
                    $percentage = number_format($percentage, 1, '.', '');
                    $projectAnalytics[$companyId]['timeline'][] = ['name' => '26 to 50 Weeks - ' . $percentage . '%', 'percentage' => $percentage];
                }
                if($weeks50To100 > 0) {
                    $percentage = ($weeks50To100 * 100) / $companyPortfolio->count();
                    $percentage = number_format($percentage, 1, '.', '');
                    $projectAnalytics[$companyId]['timeline'][] = ['name' => '51 to 100 Weeks - ' . $percentage . '%', 'percentage' => $percentage];
                }
                if($weeks100plus > 0) {
                    $percentage = ($weeks100plus * 100) / $companyPortfolio->count();
                    $percentage = number_format($percentage, 1, '.', '');
                    $projectAnalytics[$companyId]['timeline'][] = ['name' => '100+ Weeks - ' . $percentage . '%', 'percentage' => $percentage];
                }

                if(!empty($projectAnalytics[$companyId]['industry'])) {
                    $projectAnalytics[$companyId]['industry'] = array_values(Arr::sortDesc($projectAnalytics[$companyId]['industry'], static function (array $value) {
                        return $value['percentage'];
                    }));
                    $projectAnalytics[$companyId]['top_industry'] = Str::before(Arr::get(Arr::first($projectAnalytics[$companyId]['industry']), 'name', ''), ' - ');
                    $projectAnalytics[$companyId]['top_industry'] = 'The company has served the needs of several industries, with major focus on ' . $projectAnalytics[$companyId]['top_industry'] . '.';
                } else {
                    $projectAnalytics[$companyId]['top_industry'] = '';
                }

                if(!empty($projectAnalytics[$companyId]['cost'])) {
                    $projectAnalytics[$companyId]['cost'] = array_values(Arr::sortDesc($projectAnalytics[$companyId]['cost'], static function (array $value) {
                        return $value['percentage'];
                    }));
                    $projectAnalytics[$companyId]['top_cost'] = Str::before(Arr::get(Arr::first($projectAnalytics[$companyId]['cost']), 'name', ''), ' - ');
                    if(!empty($projectAnalytics[$companyId]['top_cost']) && $projectAnalytics[$companyId]['top_cost'] !== 'Not Disclosed') {
                        $projectAnalytics[$companyId]['top_cost'] = 'According to GoodFirms the company has done maximum projects in the ' . $projectAnalytics[$companyId]['top_cost'] . ' price range.';
                    } else {
                        $projectAnalytics[$companyId]['top_cost'] = 'The company has adopted a policy to not disclose their cost on majority of their projects';
                    }
                } else {
                    $projectAnalytics[$companyId]['top_cost'] = '';
                }

                if(!empty($projectAnalytics[$companyId]['timeline'])) {
                    $projectAnalytics[$companyId]['timeline'] = array_values(Arr::sortDesc($projectAnalytics[$companyId]['timeline'], static function (array $value) {
                        return $value['percentage'];
                    }));

                    $projectAnalytics[$companyId]['top_timeline'] = Str::before(Arr::get(Arr::first($projectAnalytics[$companyId]['timeline']), 'name', ''), ' - ');
                    if(!empty($projectAnalytics[$companyId]['top_timeline'])) {
                        $projectAnalytics[$companyId]['top_timeline'] = 'The company’s average project completion time is ' . $projectAnalytics[$companyId]['top_timeline'] . ' as per GoodFirms data.';
                    } else {
                        $projectAnalytics[$companyId]['top_timeline'] = '';
                    }
                } else {
                    $projectAnalytics[$companyId]['top_timeline'] = '';
                }

            }
        }

        return $projectAnalytics;
    }
}

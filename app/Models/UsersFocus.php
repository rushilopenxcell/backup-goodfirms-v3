<?php

namespace App\Models;

use App\Support\ServiceFilters;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Expression;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UsersFocus extends App
{
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function focus(): BelongsTo
    {
        return $this->belongsTo(Focus::class);
    }

    protected function getCompanyProfileIndex($rateCondition, $employeeCondition, $selectedReview): Expression
    {
        if (!empty($employeeCondition) && !empty($rateCondition) && !empty($selectedReview)) {
            return DB::raw('`company_profiles` USE INDEX (fullFilterIndex)');
        }

        if (!empty($employeeCondition) && !empty($rateCondition)) {
            return DB::raw('`company_profiles` USE INDEX (employeeHourlyRateIndex)');
        }

        if (!empty($employeeCondition) && !empty($selectedReview)) {
            return DB::raw('`company_profiles` USE INDEX (employeeTotalReviewIndex)');
        }

        if (!empty($rateCondition) && !empty($selectedReview)) {
            return DB::raw('`company_profiles` USE INDEX (hourlyRateTotalReviewIndex)');
        }

        if (!empty($employeeCondition) && empty($rateCondition) && empty($selectedReview)) {
            return DB::raw('`company_profiles` USE INDEX (employeeIndex)');
        }

        if (empty($employeeCondition) && !empty($rateCondition) && empty($selectedReview)) {
            return DB::raw('`company_profiles` USE INDEX (hourlyRateIndex)');
        }

        if (empty($employeeCondition) && empty($rateCondition) && !empty($selectedReview)) {
            return DB::raw('`company_profiles` USE INDEX (totalReviewIndex)');
        }

        return DB::raw('`company_profiles`');
    }

    public function scopeFilterQuery(Builder $query, array $queryParameter = []): Builder
    {
        /**
         * @var $categoryId
         * @var $sectionId
         * @var $focusId
         * @var $joinParent
         * @var $parentFocusId
         * @var $locationQuery
         * @var $countrySlug
         * @var $stateId
         * @var $cityId
         */
        extract($queryParameter, EXTR_PREFIX_SAME, "wddx");
        $selectedReview = ServiceFilters::getOptimizeSelectedFilters('reviews', true);

        return $query
            ->when((request()?->query('rate') || request()?->query('employees') || $selectedReview), function ($query) use ($selectedReview) {

                $rateCondition = $employeeCondition = [];

                if(request()?->query('rate')) {
                    $rateCondition = ServiceFilters::getOptimizeSelectedFilters('rate', true);
                }

                if(request()?->query('employees')) {
                    $employeeCondition = ServiceFilters::getOptimizeSelectedFilters('employees', true);
                }

                if(!empty($rateCondition) || !empty($employeeCondition) || $selectedReview) {

                    return $query->join($this->getCompanyProfileIndex($rateCondition, $employeeCondition, $selectedReview), static function ($join) use($rateCondition, $employeeCondition, $selectedReview) {

                        $join->on('company_profiles.id', '=', 'users_foci.company_profile_id');

                        if (!empty($rateCondition)) {
                            $join->whereIn('company_profiles.hourly_rate', array_values($rateCondition));
                        }

                        if (!empty($employeeCondition)) {
                            $join->whereIn('company_profiles.total_employees', $employeeCondition);
                        }

                        if ($selectedReview) {
                            $join->where('company_profiles.total_reviews', '>=', $selectedReview);
                        }

                        $join->where('company_profiles.is_active', 1);
                    });
                }

                return null;
            })
            ->when((!is_array(request()?->query('cid', '')) && (request()?->query('cid', '') !== '') && !$locationQuery), function ($query) {
                $filterLocationsCondition = ['cid'=>request()->query('cid')];
                if (!empty($filterLocationsCondition)) {

                    $query->rightJoin('locations', function ($join) use ($filterLocationsCondition) {

                        if(is_array($filterLocationsCondition)) {
                            $join->on('locations.company_profile_id', '=', 'users_foci.company_profile_id')
                                ->where('is_primary', true)
                                ->whereIn('city_id', $filterLocationsCondition);
                        } else {
                            $join->on('locations.company_profile_id', '=', 'users_foci.company_profile_id')
                                ->where([
                                    'is_primary' => true,
                                    'city_id' => $filterLocationsCondition
                                ]);
                        }
                    });
                }
            })
            ->when(( !is_array(request()?->query('sid', '')) && (request()?->query('sid', '') !== '') && !$locationQuery), function ($query) {
                $filterLocationsCondition = ['sid'=>request()->query('sid')];
                if (!empty($filterLocationsCondition)) {

                    $query->rightJoin('locations', function ($join) use ($filterLocationsCondition) {

                        if(is_array($filterLocationsCondition)) {
                            $join->on('locations.company_profile_id', '=', 'users_foci.company_profile_id')
                                ->where('is_primary', true)
                                ->whereIn('state_id', $filterLocationsCondition);
                        } else {
                            $join->on('locations.company_profile_id', '=', 'users_foci.company_profile_id')
                                ->where([
                                    'is_primary' => true,
                                    'state_id' => $filterLocationsCondition
                                ]);
                        }
                    });
                }
            })
            ->when(( !is_array(request()?->query('location', '')) && (request()?->query('location', '') !== '') && !$locationQuery), function ($query) {
                $filterLocationsCondition = ['location'=>request()->query('location')];
                if (!empty($filterLocationsCondition)) {

                    $query->rightJoin('locations', function ($join) use ($filterLocationsCondition) {

                        if(is_array($filterLocationsCondition)) {
                            $join->on('locations.company_profile_id', '=', 'users_foci.company_profile_id')
                                ->where('is_primary', true)
                                ->whereIn('country_name', $filterLocationsCondition);
                        } else {
                            $join->on('locations.company_profile_id', '=', 'users_foci.company_profile_id')
                                ->where([
                                    'is_primary' => true,
                                    'country_name' => $filterLocationsCondition
                                ]);
                        }
                    });
                }
            })
            ->when(request()?->query('services'), function ($query) {

                $filterServiceCondition = ServiceFilters::getOptimizeSelectedFilters('services', true);
                if (!empty($filterServiceCondition)) {

                    $filterServiceCondition = array_slice($filterServiceCondition, 0, 3, true);
                    foreach ($filterServiceCondition as $index => $serviceId) {
                        $query->rightJoin('users_foci AS UF' . $index, function ($join) use ($index, $serviceId) {
                            $join->on('UF' . $index . '.company_profile_id', '=', 'users_foci.company_profile_id')
                                ->where([
                                    ['UF' . $index . '.is_active', 1],
                                    ['UF' . $index . '.category_id', $serviceId],
                                    ['UF' . $index . '.is_parent', 1]
                                ]);
                        });
                    }
                }
            })
            ->when(request()?->query('industry'), function ($query) {

                $filterIndustryCondition = ServiceFilters::getOptimizeSelectedFilters('industry', true);
                if (!empty($filterIndustryCondition)) {

                    $filterIndustryCondition = array_slice($filterIndustryCondition, 0, 3, true);
                    foreach ($filterIndustryCondition as $iKey => $indId) {
                        $query->rightJoin('company_industries AS CI' . $iKey, function ($join) use ($iKey, $indId) {
                            $join->on('CI' . $iKey . '.company_profile_id', '=', 'users_foci.company_profile_id')
                                ->where([
                                    ['CI' . $iKey . '.industry_id', $indId],
                                    ['CI' . $iKey . '.percentage', '>', 0],
                                ]);
                        });
                    }
                }

                return $query;
            })
            ->when(request()?->query('client_type'), function ($query) {

                $clientTypeCondition = ServiceFilters::getOptimizeSelectedFilters('client_type', true);
                if (!empty($clientTypeCondition)) {

                    $filterClientCondition = array_slice($clientTypeCondition, 0, 3, true);
                    foreach ($filterClientCondition as $iKey => $indId) {
                        $query->rightJoin('company_clients AS CC' . $iKey, function ($join) use ($iKey, $indId) {
                            $join->on('CC' . $iKey . '.company_profile_id', '=', 'users_foci.company_profile_id')
                                ->where([
                                    ['CC' . $iKey . '.'.$indId, '>', 0],
                                ]);
                        });
                    }
                }

                return $query;
            });
    }

    /**
     * Scope a query to apply location filter
     *
     * @param Builder $query
     * @param array $queryParameter
     * @return Builder
     */
    public function scopeLocationQuery(Builder $query, array $queryParameter = []): Builder
    {
        /**
         * @var $categoryId
         * @var $sectionId
         * @var $focusId
         * @var $joinParent
         * @var $parentFocusId
         * @var $locationQuery
         * @var $countrySlug
         * @var $stateId
         * @var $cityId
         */
        extract($queryParameter, EXTR_PREFIX_SAME, "wddx");

        return $query
            ->when($locationQuery, function ($query, $locationQuery) use ($countrySlug, $stateId, $cityId,$categoryId,$featuredEnableQuery) {
                if ($locationQuery === 'country') {
                    $query->rightJoin('locations', function ($join) use ($countrySlug) {
                        $join->on('locations.company_profile_id', '=', 'users_foci.company_profile_id')
                            ->where([
                                ['is_primary', true],
                                ['country_name', $countrySlug]
                            ]);
                    });
                } elseif ($locationQuery === 'state') {
                    $query->rightJoin('locations', function ($join) use ($stateId) {
                        $join->on('locations.company_profile_id', '=', 'users_foci.company_profile_id')
                            ->where([
                                ['is_primary', true],
                                ['state_id', $stateId]
                            ]);
                    });
                } elseif ($locationQuery === "city") {
                    $query->rightJoin('locations', function ($join) use ($cityId) {
                        $join->on('locations.company_profile_id', '=', 'users_foci.company_profile_id')
                            ->where([
                                ['is_primary', true],
                                ['city_id', $cityId]
                            ]);
                    });
                }
                if($featuredEnableQuery) {
                    $query->leftJoin('company_feature_categories', function ($join) use ($categoryId) {
                        $join->on('company_feature_categories.company_profile_id', '=', 'users_foci.company_profile_id')
                            ->where([
                                ['company_feature_categories.category_id', $categoryId]
                            ]);
                    });
                }
                return $query;
            });
    }

    public function scopeCommonParentQuery(Builder $query, array $queryParameter = []): Builder
    {
        /**
         * @var $categoryId
         * @var $sectionId
         * @var $focusId
         * @var $joinParent
         * @var $parentFocusId
         * @var $locationQuery
         * @var $slug
         * @var $countrySlug
         * @var $stateId
         * @var $cityId
         */
        extract($queryParameter, EXTR_PREFIX_SAME, "wddx");

        return $query
//            ->when((request()?->query('sort_by') === '1'), function ($query) use ($categoryId, $joinParent, $parentFocusId) {
//                return $query->leftJoin('average_review_categories', function ($join) use ($categoryId, $joinParent, $parentFocusId) {
//                    $join->on('average_review_categories.company_profile_id', '=', 'users_foci.company_profile_id')
//                        ->where([
//                            ['average_review_categories.is_parent', $joinParent],
//                            ['average_review_categories.category_id', $categoryId],
//                            ['average_review_categories.focus_id', $parentFocusId],
//                        ]);
//                });
//            })
            ->when(
                    (request()?->query('sort_by') === 'reviews' || request()?->query('sort_by') === 'rating'),
                    function ($query) {
                        return $query->leftJoin('average_reviews', function ($join) {
                            $join->on('average_reviews.company_profile_id', '=', 'users_foci.company_profile_id');
                        });

                })
            ->locationQuery($queryParameter)
            ->filterQuery($queryParameter);
    }

    public function scopeParentQuery(Builder $query, array $queryParameter = []): Builder
    {
        /**
         * @var $categoryId
         * @var $sectionId
         * @var $focusId
         * @var $joinParent
         * @var $parentFocusId
         * @var $locationQuery
         * @var $slug
         * @var $countrySlug
         * @var $stateId
         * @var $cityId
         */
        extract($queryParameter, EXTR_PREFIX_SAME, "wddx");

        return $query
            ->leftJoin('company_sponsor_categories', function ($join) use ($categoryId, $sectionId, $focusId) {
                $join->on('company_sponsor_categories.company_profile_id', '=', 'users_foci.company_profile_id')
                    ->where('company_sponsor_categories.category_id', $categoryId)
                    ->where(function ($query) use ($sectionId, $focusId) {
                        $query->where('company_sponsor_categories.global', 1)
                            ->orWhere(function ($query) use ($sectionId, $focusId) {
                                $query->where([
                                    ['company_sponsor_categories.global', 0],
                                    ['company_sponsor_categories.section_id', $sectionId],
                                    ['company_sponsor_categories.focus_id', $focusId],
                                    ['company_sponsor_categories.is_child', 0],
                                    ['company_sponsor_categories.industry_id', 0]
                                ]);
                            });
                    });
            })
            ->leftJoin('company_custom_research_scores', function ($join) use ($categoryId, $sectionId, $focusId) {
                $join->on('company_custom_research_scores.company_profile_id', '=', 'users_foci.company_profile_id')
                    ->where([
                        ['company_custom_research_scores.category_id', $categoryId],
                        ['company_custom_research_scores.section_id', $sectionId],
                        ['company_custom_research_scores.focus_id', $focusId],
                        ['company_custom_research_scores.is_child', 0]
                    ]);
            })
            ->commonParentQuery($queryParameter);
    }

    public function scopeCommonChildQuery(Builder $query, array $queryParameter): Builder
    {
        /**
         * @var $categoryId
         * @var $sectionId
         * @var $focusId
         * @var $parentFocusId
         * @var $averageReviewFocusId
         * @var $slug
         * @var $countrySlug
         * @var $stateId
         * @var $cityId
         * @var $locationQuery
         */
        extract($queryParameter, EXTR_PREFIX_SAME, "wddx");

        return $query
//            ->when((request()?->query('sort_by') === '1'), function ($query) use ($categoryId, $averageReviewFocusId) {
//                return $query->leftJoin('average_review_categories', function ($join) use ($categoryId, $averageReviewFocusId) {
//                    $join->on('average_review_categories.company_profile_id', '=', 'users_foci.company_profile_id')
//                        ->where([
//                            ['average_review_categories.is_parent', 0],
//                            ['average_review_categories.category_id', $categoryId],
//                            ['average_review_categories.focus_id', $averageReviewFocusId],
//                        ]);
//                });
//            })
            ->when(
                    (request()?->query('sort_by') === 'reviews' || request()?->query('sort_by') === 'rating'),
                    function ($query) {
                        return $query->leftJoin('average_reviews', function ($join) {
                            $join->on('average_reviews.company_profile_id', '=', 'users_foci.company_profile_id');
                    });

                })
            ->locationQuery($queryParameter)
            ->filterQuery($queryParameter);
    }

    public function scopeChildQuery(Builder $query, array $queryParameter): Builder
    {
        /**
         * @var $categoryId
         * @var $sectionId
         * @var $focusId
         * @var $parentFocusId
         * @var $averageReviewFocusId
         * @var $slug
         * @var $countrySlug
         * @var $stateId
         * @var $cityId
         * @var $locationQuery
         */
        extract($queryParameter, EXTR_PREFIX_SAME, "wddx");

        return $query
            ->leftJoin('company_sponsor_categories', function ($join) use ($categoryId, $sectionId, $focusId, $parentFocusId) {
                $join->on('company_sponsor_categories.company_profile_id', '=', 'users_foci.company_profile_id')
                    ->where('company_sponsor_categories.category_id', $categoryId)
                    ->where(function ($query) use ($sectionId, $focusId, $parentFocusId) {
                        $query->where('company_sponsor_categories.global', 1)
                            ->orWhere(function ($query) use ($sectionId, $focusId, $parentFocusId) {
                                $query->where([
                                    ['company_sponsor_categories.global', 0],
                                    ['company_sponsor_categories.section_id', $sectionId],
                                    ['company_sponsor_categories.focus_id', $focusId],
                                    ['company_sponsor_categories.parent_focus_id', $parentFocusId],
                                    ['company_sponsor_categories.is_child', 1],
                                    ['company_sponsor_categories.industry_id', 0]
                                ]);
                            });
                    });
            })
//            ->leftJoin('company_feature_categories', function ($join) use ($categoryId) {
//                $join->on('company_feature_categories.company_profile_id', '=', 'users_foci.company_profile_id')
//                    ->where([
//                        ['company_feature_categories.category_id', $categoryId]
//                    ]);
//            })
            ->leftJoin('company_custom_research_scores', function ($join) use ($categoryId, $sectionId, $focusId, $parentFocusId) {
                $join->on('company_custom_research_scores.company_profile_id', '=', 'users_foci.company_profile_id')
                    ->where([
                        ['company_custom_research_scores.category_id', $categoryId],
                        ['company_custom_research_scores.section_id', $sectionId],
                        ['company_custom_research_scores.parent_focus_id', $parentFocusId],
                        ['company_custom_research_scores.focus_id', $focusId],
                        ['company_custom_research_scores.is_child', 1]
                    ]);
            })
            ->commonChildQuery($queryParameter);
    }

    public function scopeCommonIndustryQuery(Builder $query, array $queryParameter): Builder
    {
        /**
         * @var $categoryId
         * @var $industryId
         * @var $locationQuery
         */
        extract($queryParameter, EXTR_PREFIX_SAME, "wddx");

        return $query
            ->rightJoin('company_industries', static function ($join) use ($industryId) {
                $join->on('company_industries.company_profile_id', '=', 'users_foci.company_profile_id')
                    ->where([
                        ['company_industries.industry_id', $industryId]
                    ]);
            })
//            ->leftJoin('industry_custom_ranks', static function ($join) use ($categoryId, $industryId) {
//                $join->on('industry_custom_ranks.company_profile_id', '=', 'users_foci.company_profile_id')
//                    ->where([
//                        ['industry_custom_ranks.category_id', $categoryId],
//                        ['industry_custom_ranks.industry_id', $industryId]
//                    ]);
//            })
            ->when(
                (request()?->query('sort_by') !== 'reviews' && request()?->query('sort_by') !== 'rating'), static function ($query) use ($categoryId, $industryId) {
                return $query->leftJoin('industry_custom_ranks', static function ($join) use ($categoryId, $industryId) {
                    $join->on('industry_custom_ranks.company_profile_id', '=', 'users_foci.company_profile_id')
                        ->where([
                            ['industry_custom_ranks.category_id', $categoryId],
                            ['industry_custom_ranks.industry_id', $industryId]
                        ]);
                });
            })
            ->when(
                (request()?->query('sort_by') === 'reviews' || request()?->query('sort_by') === 'rating'),
                function ($query) {
                    return $query->leftJoin('average_reviews', function ($join) {
                        $join->on('average_reviews.company_profile_id', '=', 'users_foci.company_profile_id');
                    });

                })

//            ->leftJoin('company_sponsor_categories', static function ($join) use ($categoryId,$industryId) {
//                $join->on('company_sponsor_categories.company_profile_id', '=', 'users_foci.company_profile_id')
//                    ->where(static function ($query) use ($categoryId, $industryId) {
//                        $query->where([['company_sponsor_categories.global', 1], ['company_sponsor_categories.category_id', $categoryId]])
//                            ->orWhere([
//                                ['company_sponsor_categories.category_id', $categoryId],
//                                ['company_sponsor_categories.industry_id', $industryId]
//                            ]);
//                    });
//            })


//            ->when((request()?->query('sort_by') !== '1'), static function ($query) use ($categoryId, $industryId) {
//                return $query->leftJoin('industry_custom_ranks', static function ($join) use ($categoryId, $industryId) {
//                    $join->on('industry_custom_ranks.company_profile_id', '=', 'users_foci.company_profile_id')
//                        ->where([
//                            ['industry_custom_ranks.category_id', $categoryId],
//                            ['industry_custom_ranks.industry_id', $industryId]
//                        ]);
//                });
//            })
//            ->when((request()?->query('sort_by') === '1'), static function ($query) use ($categoryId) {
//                return $query->leftJoin('average_review_categories', static function ($join) use ($categoryId) {
//                    $join->on('average_review_categories.company_profile_id', '=', 'users_foci.company_profile_id')
//                        ->where([
//                            ['average_review_categories.is_parent', 1],
//                            ['average_review_categories.category_id', $categoryId]
//                        ]);
//                });
//            })
            ->filterQuery($queryParameter);
    }

    public function scopeIndustryQuery(Builder $query, array $queryParameter): Builder
    {
        /**
         * @var $categoryId
         * @var $industryId
         * @var $locationQuery
         */
        extract($queryParameter, EXTR_PREFIX_SAME, "wddx");

        return $query
            ->leftJoin('company_sponsor_categories', static function ($join) use ($categoryId,$industryId) {
                $join->on('company_sponsor_categories.company_profile_id', '=', 'users_foci.company_profile_id')
                    ->where(static function ($query) use ($categoryId, $industryId) {
                        $query->where([['company_sponsor_categories.global', 1], ['company_sponsor_categories.category_id', $categoryId]])
                            ->orWhere(function ($query) use ($categoryId, $industryId) {
                                $query->where([
                                    ['company_sponsor_categories.category_id', $categoryId],
                                    ['company_sponsor_categories.industry_id', $industryId]
                                ]);
                            });
                    });
            })
            ->leftJoin('company_custom_research_scores', function ($join) use ($categoryId) {
                $join->on('company_custom_research_scores.company_profile_id', '=', 'users_foci.company_profile_id')
                    ->where([
                        ['company_custom_research_scores.category_id', $categoryId],
                        ['company_custom_research_scores.is_parent', 1]
                    ]);
            })
            ->commonIndustryQuery($queryParameter);
    }

    public static function getParentFocusPercentage($companiesListIds, $categoryId): array
    {
        return self::whereIn('company_profile_id', $companiesListIds)
            ->where([
                ['category_id', $categoryId],
                ['is_parent', 1]
            ])
            ->pluck('percentage', 'company_profile_id')
            ->toArray();
    }
}

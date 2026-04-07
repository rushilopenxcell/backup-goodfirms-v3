<?php

namespace App\Support;

use App\Analytics\Period;
use App\Analytics\OrderBy;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;
use Google\Analytics\Data\V1beta\Filter;
use Illuminate\Support\Facades\Validator;
use App\Analytics\Exceptions\InvalidPeriod;
use Psr\Container\NotFoundExceptionInterface;
use Psr\Container\ContainerExceptionInterface;
use Google\Analytics\Data\V1beta\FilterExpression;
use Google\Analytics\Data\V1beta\Filter\InListFilter;
use Google\Analytics\Data\V1beta\Filter\StringFilter;
use Google\Analytics\Data\V1beta\FilterExpressionList;
use Google\Analytics\Data\V1beta\Filter\StringFilter\MatchType;

class Analytics
{
    public static function validateStatsRequest(): true|JsonResponse
    {
        $validator = Validator::make(request()->all(), [
            'id' => 'required|integer',
            'from_date' => 'date',
            'to_date' => 'date|after_or_equal:from_date'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        return true;
    }

    public static function validateRequest(string $slug = ''): true|JsonResponse
    {
        $requiredFields = Arr::add(request()->all(), 'slug', $slug);
        $validator = Validator::make($requiredFields, [
            'slug' => [
                'required',
                Rule::in(['impressions', 'website-visits', 'profile-views'])
            ],
            'id' => 'required|integer',
            'from_date' => 'date',
            'to_date' => 'date|after_or_equal:from_date'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        return true;
    }

    /**
     * @throws InvalidPeriod
     */
    public static function getPeriod(): Period
    {
        $numberOfDays = 29;
        $end = Carbon::today()->subDays(2)->endOfDay();
        $start = $end->copy()->subDays($numberOfDays)->startOfDay();

        if (!empty($startDate = request()?->query('from_date', $start)) && !empty($endDate = request()?->query('to_date', $end))) {

            $start = Carbon::parse($startDate)->startOfDay();
            $end = Carbon::parse($endDate)->endOfDay();

        } else {

            $end = Carbon::today()->subDays(2)->endOfDay();
            $start = $end->copy()->subDays($numberOfDays)->startOfDay();
        }

        return new Period($start, $end);
    }

    public static function getStatsDimensions(): array
    {
        return ['customEvent:event_category'];
    }

    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public static function getStatsDimensionFilter(): FilterExpression
    {
        return new FilterExpression([
            'and_group' => new FilterExpressionList([
                'expressions' => [
                    new FilterExpression([
                        'filter' => new Filter([
                            'field_name' => 'customEvent:event_category',
                            'in_list_filter' => new InListFilter([
                                'values' => [
                                    'Service - Listing',
                                    'Impression',
                                    'Website_Visits',
                                    'Profile_Visits'
                                ]
                            ])
                        ])
                    ]),
                    new FilterExpression([
                        'filter' => new Filter([
                            'field_name' => 'customEvent:event_id',
                            'string_filter' => new StringFilter([
                                'match_type' => MatchType::EXACT,
                                'value' => request()?->get('id', 0),
                            ]),
                        ])
                    ])
                ]
            ])
        ]);
    }

    public static function getProcessedStatsResults(Collection $analyticsData): Collection
    {
        if($analyticsData->get('count', 0) > 0) {

            $result = collect();
            $analyticsData->get('item', collect())->mapWithKeys(function ($item, $key) use ($result) {

                $key = array_key_exists('customEvent:event_category', $item) ? $item['customEvent:event_category'] : $key;
                $eventCount = array_key_exists('eventCount', $item) ? (int) $item['eventCount'] : 0;

                if ($key === 'Service - Listing' && $result->has('Impression')) {
                    $eventCount += $result->get('Impression', 0);
                }

                if ($key === 'Impression' && $result->has('Impression')) {
                    $eventCount += $result->get('Impression', 0);
                }

                $result->put(($key === 'Service - Listing') ? 'Impression' : $key, $eventCount);

                return [$key => $eventCount];
            });

            return $result;
        }

        return collect([
            'Impression' => 0,
            'Website_Visits' => 0,
            'Profile_Visits' => 0
        ]);
    }

    public static function getSummaryDimensions(): array
    {
        $dimensions = ['date'];

        if(!empty($format = request()?->query('period', ''))) {
            if($format === 'week') {
                $dimensions = ['isoYearIsoWeek'];
            } elseif ($format === 'month') {
                $dimensions = ['yearMonth'];
            }
        }

        return $dimensions;
    }

    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    protected static function getCommonDimensionFilters(string $slug = ''): array
    {
        $categoryFilter = [];

        if($slug === 'impressions') {
            $categoryFilter = [
                'Service - Listing',
                'Impression'
            ];
        } elseif ($slug === 'website-visits') {
            $categoryFilter = [
                'Website_Visits'
            ];
        } elseif ($slug === 'profile-views') {
            $categoryFilter = [
                'Profile_Visits'
            ];
        }

        return [
            new FilterExpression([
                'filter' => new Filter([
                    'field_name' => 'customEvent:event_category',
                    'in_list_filter' => new InListFilter([
                        'values' => $categoryFilter
                    ])
                ]),
            ]),
            new FilterExpression([
                'filter' => new Filter([
                    'field_name' => 'customEvent:event_id',
                    'string_filter' => new StringFilter([
                        'match_type' => MatchType::EXACT,
                        'value' => request()?->get('id', 0),
                    ]),
                ]),
            ])
        ];
    }

    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public static function getDimensionFilter(string $slug = ''): FilterExpression
    {
        $filter = self::getCommonDimensionFilters($slug);

        if(!empty($url = request()?->get('page', ''))) {

            $isFullUrl = false;
            if($url === '/' || preg_match("/^((?:https?:\/\/|www\.)(?:[-a-z0-9]+\.)*[-a-z0-9]+.*)$/i", $url)) {
                $url = parse_url($url, PHP_URL_PATH);
                $isFullUrl = true;
            } elseif(!Str::contains($url, 'not set')) {
                $url = Str::replace(' ', '-', $url);
            }

            $urlFilter = new FilterExpression([
                'filter' => new Filter([
                    'field_name' => 'landingPage',
                    'string_filter' => new StringFilter([
                        'match_type' => ($isFullUrl) ? MatchType::EXACT : MatchType::CONTAINS,
                        'value' => urldecode(Str::lower($url))
                    ])
                ])
            ]);

            $filter[] = $urlFilter;
        }

        if(!empty($country = request()?->get('country', ''))) {
            $countryFilter = new FilterExpression([
                'filter' => new Filter([
                    'field_name' => 'countryId',
                    'string_filter' => new StringFilter([
                        'match_type' => MatchType::EXACT,
                        'value' => Str::upper($country)
                    ])
                ])
            ]);

            $filter[] = $countryFilter;
        }

        if(!empty($device = request()?->get('device', '')) && Str::lower($device) !== 'all') {
            $deviceFilter = new FilterExpression([
                'filter' => new Filter([
                    'field_name' => 'deviceCategory',
                    'string_filter' => new StringFilter([
                        'match_type' => MatchType::EXACT,
                        'value' => Str::lower($device)
                    ])
                ])
            ]);

            $filter[] = $deviceFilter;
        }

        return new FilterExpression([
            'and_group' => new FilterExpressionList([
                'expressions' => $filter
            ])
        ]);
    }

    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public static function getPageDetailDimensionFilter(): FilterExpression
    {
        return new FilterExpression([
            'and_group' => new FilterExpressionList([
                'expressions' => [
                    new FilterExpression([
                        'filter' => new Filter([
                            'field_name' => 'customEvent:event_category',
                            'in_list_filter' => new InListFilter([
                                'values' => [
                                    'Service - Listing',
                                    'Impression',
                                    'Website_Visits',
                                    'Profile_Visits'
                                ]
                            ])
                        ])
                    ]),
                    new FilterExpression([
                        'filter' => new Filter([
                            'field_name' => 'landingPage',
                            'in_list_filter' => new InListFilter([
                                'values' => Arr::map(request()?->get('urls', []), static function ($url) {
                                    return urldecode(Str::lower($url));
                                })
                            ])
                        ])
                    ]),
                    new FilterExpression([
                        'filter' => new Filter([
                            'field_name' => 'customEvent:event_id',
                            'string_filter' => new StringFilter([
                                'match_type' => MatchType::EXACT,
                                'value' => request()?->get('id', 0)
                            ])
                        ])
                    ])
                ]
            ])
        ]);
    }

    public static function getSummaryOrderBy(): array
    {
        $orderBy = [
            OrderBy::dimension('date')
        ];

        if(!empty($format = request()?->query('period', ''))) {
            if($format === 'week') {
                $orderBy = [
                    OrderBy::dimension('isoYearIsoWeek')
                ];
            } elseif ($format === 'month') {
                $orderBy = [
                    OrderBy::dimension('yearMonth')
                ];
            }
        }

        return $orderBy;
    }

    public static function getProcessedSummaryResults(Collection $analyticsData): Collection
    {
        $total = 0;
        if($analyticsData->get('count', 0) > 0) {
            $item = $analyticsData->get('item', collect())->map(static function ($item) use(&$total) {

                if (array_key_exists('date', $item)) {

                    $item['date'] = $item['date']->getTimestampMs();
                } elseif (array_key_exists('isoYearIsoWeek', $item)) {

                    $year = (int) Str::substr($item['isoYearIsoWeek'], 0, 4);
                    $week = (int) Str::substr($item['isoYearIsoWeek'], 4, 2);

                    $item['date'] = Carbon::now()->setISODate($year, $week)->startOfWeek()->getTimestampMs();
                    unset($item['isoYearIsoWeek']);
                } elseif (array_key_exists('yearMonth', $item)) {

                    $year = (int) Str::substr($item['yearMonth'], 0, 4);
                    $month = (int) Str::substr($item['yearMonth'], 4, 2);

                    $item['date'] = Carbon::now()->setMonth($month)->setYear($year)->startOfMonth()->getTimestampMs();
                    unset($item['yearMonth']);
                }

                if(array_key_exists('eventCount', $item)) {

                    $eventCount = (int) $item['eventCount'];
                    $total += $eventCount;
                    $item['total'] = $eventCount;
                    unset($item['eventCount']);
                }

                return array_values($item);
            });

            return $analyticsData->replace([
                'total' => $total,
                'item' => $item
            ]);
        }

        return $analyticsData;
    }

    public static function getProcessedDetailResults(Collection $analyticsData): Collection
    {
        if($analyticsData->get('count', 0) > 0) {
            $item = $analyticsData->get('item', collect())->map(static function ($item) {

                if(array_key_exists('landingPage', $item)) {
                    $item['page'] = $item['landingPage'];
                    unset($item['landingPage']);
                }

                if(array_key_exists('deviceCategory', $item)) {
                    $item['device'] = $item['deviceCategory'];
                    unset($item['deviceCategory']);
                }

                if(array_key_exists('eventCount', $item)) {
                    $item['total'] = (int) $item['eventCount'];
                    unset($item['eventCount']);
                }

                return $item;
            });

            return $analyticsData->replace(['item' => $item]);
        }

        return $analyticsData;
    }

    /**
     * @throws NotFoundExceptionInterface
     * @throws ContainerExceptionInterface
     */
    public static function getDetailDimensions(): array
    {
        if (empty(request()?->get('country', '')) && (empty($device = request()?->get('device', '')) || Str::lower($device) === 'all')) {
            return ['landingPage'];
        }

        if (!empty(request()?->get('country', '')) && (empty($device = request()?->get('device', '')) || Str::lower($device) === 'all')) {
            return ['landingPage', 'country'];
        }

        if (empty(request()?->get('country', '')) && (!empty($device = request()?->get('device', '')) && Str::lower($device) !== 'all')) {
            return ['landingPage', 'deviceCategory'];
        }

        if (!empty(request()?->get('country', '')) && (!empty($device = request()?->get('device', '')) && Str::lower($device) !== 'all')) {
            return ['landingPage', 'country', 'deviceCategory'];
        }

        return ['landingPage'];
    }

    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public static function getPageDetailSummaryDimensionFilter(string $slug = ''): FilterExpression
    {
        $filter = self::getCommonDimensionFilters($slug);

        $urlFilter = new FilterExpression([
            'filter' => new Filter([
                'field_name' => 'landingPage',
                'string_filter' => new StringFilter([
                    'match_type' => MatchType::EXACT,
                    'value' => urldecode(Str::lower(request()?->get('url', '')))
                ])
            ])
        ]);

        $filter[] = $urlFilter;

        return new FilterExpression([
            'and_group' => new FilterExpressionList([
                'expressions' => $filter
            ])
        ]);
    }

    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public static function getPageDetailExtraSummaryDimensionFilter(): FilterExpression
    {
        return new FilterExpression([
            'and_group' => new FilterExpressionList([
                'expressions' => [
                    new FilterExpression([
                        'filter' => new Filter([
                            'field_name' => 'customEvent:event_category',
                            'string_filter' => new StringFilter([
                                'match_type' => MatchType::EXACT,
                                'value' => 'Website_Visits'
                            ])
                        ])
                    ]),
                    new FilterExpression([
                        'filter' => new Filter([
                            'field_name' => 'landingPage',
                            'string_filter' => new StringFilter([
                                'match_type' => MatchType::EXACT,
                                'value' => urldecode(Str::lower(request()?->get('url', '')))
                            ])
                        ])
                    ]),
                    new FilterExpression([
                        'filter' => new Filter([
                            'field_name' => 'customEvent:event_id',
                            'string_filter' => new StringFilter([
                                'match_type' => MatchType::EXACT,
                                'value' => request()?->get('id', 0)
                            ])
                        ])
                    ])
                ]
            ])
        ]);
    }

    public static function getMultiDimensionFilter(string $slug, array $ids): FilterExpression
    {
//        // 1. Category Filter (Exactly like your single logic)
//        $categoryFilter = match($slug) {
//            'impressions' => ['Service - Listing', 'Impression'],
//            'website-visits' => ['Website_Visits', 'Profile_Visits'],
//            'profile-views' => ['Profile_Visits'],
//            default => []
//        };

        $filters = [
            // 1. Filter by Category (EXCLUDING Impressions)
            new FilterExpression([
                'not_expression' => new FilterExpression([
                    'filter' => new Filter([
                        'field_name' => 'customEvent:event_category',
                        'in_list_filter' => new InListFilter([
                            'values' => ['Impression'] // Excludes both common impression names
                        ])
                    ])
                ])
            ]),

            // 2. Filter by Multiple IDs (INCLUDING these IDs)
            new FilterExpression([
                'filter' => new Filter([
                    'field_name' => 'customEvent:event_id',
                    'in_list_filter' => new InListFilter(['values' => $ids])
                ])
            ])
        ];

        // 2. ADD THE MISSING COUNTRY FILTER (This is why your numbers were high)
        if (!empty($country = request()?->get('country', ''))) {
            $filters[] = new FilterExpression([
                'filter' => new Filter([
                    'field_name' => 'countryId',
                    'string_filter' => new Filter\StringFilter([
                        'match_type' => Filter\StringFilter\MatchType::EXACT,
                        'value' => Str::upper($country)
                    ])
                ])
            ]);
        }

        // 3. ADD DEVICE FILTER (Optional, for consistency)
        if (!empty($device = request()?->get('device', '')) && Str::lower($device) !== 'all') {
            $filters[] = new FilterExpression([
                'filter' => new Filter([
                    'field_name' => 'deviceCategory',
                    'string_filter' => new Filter\StringFilter([
                        'match_type' => Filter\StringFilter\MatchType::EXACT,
                        'value' => Str::lower($device)
                    ])
                ])
            ]);
        }

        return new FilterExpression([
            'and_group' => new FilterExpressionList([
                'expressions' => $filters
            ])
        ]);
    }

    public static function processMultiResults(Collection $analyticsData): Collection
    {
        $tz     = 'America/Los_Angeles';
        $format = request()?->query('period', '');
        $results = collect();
        $items  = $analyticsData->get('item', collect());

        $items->each(function ($item) use ($results, $tz, $format) {

            $id = $item['customEvent:event_id'] ?? 'unknown';

            if (!$results->has($id)) {
                $results->put($id, ['total' => 0, 'data' => []]);
            }

            $timestamp = 0;

            if (array_key_exists('date', $item)) {

                $date = $item['date']->setTimezone($tz);

                if ($format === 'week') {
                    // $date->format('w') = 0 (Sun) to 6 (Sat)
                    // subDays() brings any day back to its Sunday
                    $dayOfWeek = (int) $date->format('w');
                    $sunday    = $date->copy()->subDays($dayOfWeek)->startOfDay();
                    $timestamp = $sunday->getTimestampMs();
                } else {
                    $timestamp = $date->startOfDay()->getTimestampMs();
                }

            } elseif (array_key_exists('yearMonth', $item)) {

                $year  = (int) substr($item['yearMonth'], 0, 4);
                $month = (int) substr($item['yearMonth'], 4, 2);
                $timestamp = Carbon::now($tz)
                    ->setYear($year)
                    ->setMonth($month)
                    ->startOfMonth()
                    ->getTimestampMs();
            }

            $count = (int) $item['totalUsers'];
            $group = $results->get($id);
            $group['total'] += $count;

            // Merge rows that fall in the same Sunday week
            $existingIndex = null;
            foreach ($group['data'] as $i => $row) {
                if ($row[0] === $timestamp) {
                    $existingIndex = $i;
                    break;
                }
            }

            if ($existingIndex !== null) {
                $group['data'][$existingIndex][1] += $count;
            } else {
                $group['data'][] = [$timestamp, $count];
            }

            $results->put($id, $group);
        });

        return $results;
    }

    public static function getLAPeriod(): Period
    {
        $tz = 'America/Los_Angeles';
        $numberOfDays = 29;

        $end = Carbon::today($tz)->subDays(2)->endOfDay();
        $start = $end->copy()->subDays($numberOfDays)->startOfDay();

        if (!empty($startDate = request()?->query('from_date', $start)) && !empty($endDate = request()?->query('to_date', $end))) {
            $start = Carbon::parse($startDate, $tz)->startOfDay();
            $end = Carbon::parse($endDate, $tz)->endOfDay();
        } else {
            $end = Carbon::today($tz)->subDays(2)->endOfDay();
            $start = $end->copy()->subDays($numberOfDays)->startOfDay();
        }

        return new Period($start, $end);
    }


    public static function get(
        Period $period,
        array                    $metrics,
        array                    $dimensions = [],
        ?FilterExpression        $dimensionFilter = null,
        array                    $orderBy = [],
        int                      $maxResults = 250000,
        int                      $offset = 0,
        bool                     $keepEmptyRows = false,
        ?FilterExpression        $metricFilter = null,
    ): Collection {
        return \App\Analytics\Facades\Analytics::get($period, $metrics, $dimensions, $maxResults, $orderBy, $offset, $dimensionFilter, $keepEmptyRows, $metricFilter);
    }
}

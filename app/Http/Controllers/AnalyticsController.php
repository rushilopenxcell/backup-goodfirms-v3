<?php

namespace App\Http\Controllers;

use App\Analytics\OrderBy;
use App\Support\Analytics;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use App\Analytics\Exceptions\InvalidPeriod;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;


class AnalyticsController extends Controller
{
    public function stats(): true|Collection|JsonResponse
    {
        if(($response = Analytics::validateStatsRequest()) !== true) {
            return $response;
        }

        try {
            $analyticsData = Analytics::get(
                Analytics::getPeriod(),
                ['eventCount'],
                Analytics::getStatsDimensions(),
                Analytics::getStatsDimensionFilter()
            );
        } catch (InvalidPeriod|NotFoundExceptionInterface|ContainerExceptionInterface) {
            $analyticsData = collect();
        }

        return Analytics::getProcessedStatsResults($analyticsData);
    }

    public function index(string $slug = ''): true|Collection|JsonResponse
    {
        if(($response = Analytics::validateRequest($slug)) !== true) {
            return $response;
        }

        $result = collect();
        $summaryResult = collect();

        $summaryData = $this->getSummaryAnalytics($slug);
        $summaryResult->put('summary', $summaryData->get('item', collect()));
        $result->put('total', $summaryData->get('total', 0));

        if(!empty(request()?->query('period', ''))) {

            $result->put('data', $summaryResult);
        } else {

            $detailedData = $this->getDetailAnalytics($slug);
            $detailedResult = collect();
            $detailedResult->put('detail', $detailedData);

            $result->put('data', $summaryResult->merge($detailedResult));
        }

        return $result;
    }

    public function getSummaryAnalytics(string $slug = ''): Collection
    {
        try {
            $summaryData = Analytics::get(
                Analytics::getPeriod(),
                ['eventCount'],
                Analytics::getSummaryDimensions(),
                Analytics::getDimensionFilter($slug),
                Analytics::getSummaryOrderBy(),
            );
        } catch (InvalidPeriod|NotFoundExceptionInterface|ContainerExceptionInterface) {
            $summaryData = collect();
        }

        return Analytics::getProcessedSummaryResults($summaryData);
    }

    public function getDetailAnalytics(string $slug = ''): Collection
    {
        try {
            $detailedData = Analytics::get(
                Analytics::getPeriod(),
                ['eventCount'],
                Analytics::getDetailDimensions(),
                Analytics::getDimensionFilter($slug)
            );
        } catch (InvalidPeriod|NotFoundExceptionInterface|ContainerExceptionInterface) {
            $detailedData = collect();
        }

        return Analytics::getProcessedDetailResults($detailedData);
    }

    public function getPagesSummaryAnalytics(Request $request): JsonResponse|Collection
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|integer',
            'urls' => ['required', 'array', 'min:1'],
            'urls.*' => ['required', 'string']
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $analyticsData = collect();
        $result = collect();
        $result->put('data', collect());

        try {
            $analyticsData = Analytics::get(
                Analytics::getPeriod(),
                ['eventCount'],
                ['customEvent:event_category', 'landingPage'],
                Analytics::getPageDetailDimensionFilter()
            );
        } catch (InvalidPeriod|NotFoundExceptionInterface|ContainerExceptionInterface) {
        }

        $analyticsData->get('item', collect())->groupBy('landingPage')->mapWithKeys(function (Collection $items, string $url) use($result) {

            $result->get('data', collect())->put($url, collect());
            $items->map(function ($item, $key) use ($url, $result) {

                $category = array_key_exists('customEvent:event_category', $item) ? $item['customEvent:event_category'] : $key;
                $eventCount = array_key_exists('eventCount', $item) ? (int) $item['eventCount'] : 0;

                if ($category === 'Service - Listing' && $result->get('data', collect())->get($url, collect())->has('Impression')) {
                    $eventCount += $result->get('data', collect())->get($url, collect())->get('Impression', 0);
                }

                if ($category === 'Impression' && $result->get('data', collect())->get($url, collect())->has('Impression')) {
                    $eventCount += $result->get('data', collect())->get($url, collect())->get('Impression', 0);
                }

                $result->get('data', collect())->get($url, collect())->put(($category === 'Service - Listing') ? 'Impression' : $category, $eventCount);
            });

            return [$url, $items];
        });

        return $result;
    }

    public function getPageDetailAnalytics(Request $request): JsonResponse|Collection
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|integer',
            'url' => ['required', 'string']
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $analyticsData = $this->getPageDetailAnalyticsSummary();
        $extraAnalyticsData = $this->getPageDetailExtraAnalyticsSummary();

        foreach ($extraAnalyticsData as $key => $item) {
            $analyticsData->put($key, $item);
        }

        return $analyticsData;
    }

    protected function getPageDetailAnalyticsSummary(): Collection
    {
        $analyticsData = collect();
        $types = ['impressions', 'website-visits', 'profile-views'];

        foreach ($types as $type) {

            try {
                $result = Analytics::get(
                    Analytics::getPeriod(),
                    ['eventCount'],
                    ['date'],
                    Analytics::getPageDetailSummaryDimensionFilter($type),
                    [
                        OrderBy::dimension('date'),
                    ]
                );

                $analyticsData->put($type, $this->getProcessedPageDetailResults($result));
            } catch (InvalidPeriod|NotFoundExceptionInterface|ContainerExceptionInterface) {
                $analyticsData->put($type, collect());
            }
        }

        return $analyticsData;
    }

    protected function getPageDetailExtraAnalyticsSummary(): Collection
    {
        $analyticsData = collect();
        $types = [
            'country' => 'countryId',
            'device' => 'deviceCategory'
        ];

        foreach ($types as $type => $dimension) {

            try {
                $result = Analytics::get(
                    Analytics::getPeriod(),
                    ['eventCount'],
                    [$dimension],
                    Analytics::getPageDetailExtraSummaryDimensionFilter(),
                    [
                        OrderBy::metric('eventCount', true)
                    ]
                );

                $analyticsData->put($type, $this->getProcessedPageDetailExtraResults($result, $dimension));
            } catch (InvalidPeriod|NotFoundExceptionInterface|ContainerExceptionInterface) {
                $analyticsData->put($type, collect());
            }
        }

        return $analyticsData;
    }

    protected function getProcessedPageDetailResults(Collection $analyticsData): Collection
    {
        $result = collect();
        $result->put('total', $analyticsData->get('item', collect())->sum('eventCount'));

        $item = $analyticsData->get('item', collect())->map(static function ($item) {

            if (array_key_exists('date', $item)) {
                $item['date'] = $item['date']->getTimestampMs();
            }

            if(array_key_exists('eventCount', $item)) {
                $eventCount = (int) $item['eventCount'];
                $item['total'] = $eventCount;
                unset($item['eventCount']);
            }

            return array_values($item);
        });

        $result->put('item',$item);
        return $result;
    }

    protected function getProcessedPageDetailExtraResults(Collection $analyticsData, $dimension): Collection
    {
        return $analyticsData->get('item', collect())->map(static function ($item) use($dimension) {

            if (array_key_exists($dimension, $item)) {
                $item['name'] = Str::ucfirst($item[$dimension]);
                unset($item[$dimension]);
            }

            if(array_key_exists('eventCount', $item)) {
                $eventCount = (int)     $item['eventCount'];
                $item['y'] = $eventCount;
                unset($item['eventCount']);
            }

            if($dimension === 'deviceCategory') {
                $item['color'] = Arr::get(config('global.device_color', []), Str::lower($item['name']), '#7F8BA5');
            }

            return $item;
        });
    }

    public function multiIndex(string $slug = ''): JsonResponse
    {
        // ... validation ...
        $ids = explode(',', request('id'));
        $period = Analytics::getPeriod();

        // DYNAMIC DIMENSIONS: This gets ['date'], ['isoYearIsoWeek'], or ['yearMonth']
        $dimensions = Analytics::getSummaryDimensions();

        // Always add event_id to separate the data for multiple IDs
        $dimensions[] = 'customEvent:event_id';

        // DYNAMIC ORDER BY: This ensures the data is sorted by week/month/date correctly
        $orderBy = Analytics::getSummaryOrderBy();

        try {
            $analyticsData = Analytics::get(
                $period,
                ['totalUsers'],
                $dimensions,
                Analytics::getMultiDimensionFilter($slug, $ids),
                $orderBy
            );

            // Process using the existing helper which handles week/month timestamps
            $processed = Analytics::processMultiResults($analyticsData);

            return response()->json($processed);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}

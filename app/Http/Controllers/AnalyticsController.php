<?php

namespace App\Http\Controllers;

use App\Analytics\Exceptions\InvalidPeriod;
use App\Support\Analytics;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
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
                10000,
                [],
                0,
                Analytics::getStatsDimensionFilter()
            );
        } catch (InvalidPeriod) {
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

            $result->put('data', [
                $summaryResult
            ]);
        } else {

            $detailedData = $this->getDetailAnalytics($slug);
            $detailedResult = collect();
            $detailedResult->put('detail', $detailedData);

            $result->put('data', [
                $summaryResult->merge($detailedResult)
            ]);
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
                10000,
                Analytics::getSummaryOrderBy(),
                0,
                Analytics::getDimensionFilter($slug)
            );
        } catch (InvalidPeriod) {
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
                request()?->query('limit', 10),
                [],
                request()?->query('offset', 0),
                Analytics::getDimensionFilter($slug)
            );
        } catch (InvalidPeriod) {
            $detailedData = collect();
        }

        return Analytics::getProcessedDetailResults($detailedData);
    }

    public function getPageDetailAnalytics(Request $request): JsonResponse|Collection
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
                ['customEvent:event_category', 'fullPageUrl'],
                250000,
                [],
                0,
                Analytics::getPageDetailDimensionFilter()
            );
        } catch (InvalidPeriod|NotFoundExceptionInterface|ContainerExceptionInterface) {
        }

        $analyticsData->get('item', collect())->groupBy('fullPageUrl')->mapWithKeys(function (Collection $items, string $url) use($result) {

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
}

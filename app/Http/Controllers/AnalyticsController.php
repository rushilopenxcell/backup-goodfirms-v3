<?php

namespace App\Http\Controllers;

use App\Analytics\Exceptions\InvalidPeriod;
use App\Support\Analytics;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;

class AnalyticsController extends Controller
{
    /**
     * @throws InvalidPeriod
     */
    public function stats(): true|Collection|JsonResponse
    {
        if(($response = Analytics::validateStatsRequest()) !== true) {
            return $response;
        }

        $analyticsData = Analytics::get(
            Analytics::getPeriod(),
            ['eventCount'],
            Analytics::getStatsDimensions(),
            10000,
            [],
            0,
            Analytics::getStatsDimensionFilter()
        );

        return Analytics::getProcessedStatsResults($analyticsData);
    }

    /**
     * @throws InvalidPeriod
     */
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

    /**
     * @throws InvalidPeriod
     */
    public function getSummaryAnalytics(string $slug = ''): Collection
    {
        $summaryData = Analytics::get(
            Analytics::getPeriod(),
            ['eventCount'],
            Analytics::getSummaryDimensions(),
            10000,
            Analytics::getSummaryOrderBy(),
            0,
            Analytics::getDimensionFilter($slug)
        );

        return Analytics::getProcessedSummaryResults($summaryData);
    }

    /**
     * @throws InvalidPeriod
     */
    public function getDetailAnalytics(string $slug = ''): Collection
    {
        $detailedData = Analytics::get(
            Analytics::getPeriod(),
            ['eventCount'],
            Analytics::getDetailDimensions(),
            request()?->query('limit', 10),
            [],
            request()?->query('offset', 0),
            Analytics::getDimensionFilter($slug)
        );

        return Analytics::getProcessedDetailResults($detailedData);
    }
}

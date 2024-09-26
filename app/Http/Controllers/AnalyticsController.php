<?php

namespace App\Http\Controllers;

use App\Analytics\Exceptions\InvalidPeriod;
use App\Support\Analytics;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;
use Symfony\Component\VarDumper\VarDumper;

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
    public function impressions(): true|Collection|JsonResponse
    {
        if(($response = Analytics::validateRequest()) !== true) {
            return $response;
        }

        $result = collect();
        $chartResult = collect();

        $impressionsChartData = Analytics::get(
            Analytics::getPeriod(),
            ['eventCount'],
            Analytics::getImpressionDimensions(),
             10000,
            Analytics::getImpressionOrderBy(),
            0,
            Analytics::getImpressionDimensionFilter()
        );
        $impressionsChartData = Analytics::getProcessedImpressionResults($impressionsChartData);

        $chartResult->put('chart', $impressionsChartData->get('item', collect()));
        $result->put('totalImpression', $impressionsChartData->get('totalImpression', 0));

        if(!empty(request()?->query('period', ''))) {

            $result->put('impressions', [
                $chartResult
            ]);
        } else {

            $detailedImpressionsData = $this->detailedImpressions();
            $detailedResult = collect();
            $detailedResult->put('detail', $detailedImpressionsData);

            $result->put('impressions', [
                $chartResult,
                $detailedResult
            ]);
        }

        return $result;
    }

    /**
     * @throws InvalidPeriod
     */
    public function detailedImpressions(): Collection
    {
        $detailedImpressionsData = Analytics::get(
            Analytics::getPeriod(),
            ['eventCount'],
            Analytics::getImpressionTableDimensions(),
            request()?->query('limit', 10),
            [],
            request()?->query('offset', 0),
            Analytics::getImpressionDimensionFilter()
        );

        return Analytics::getProcessedImpressionTableResults($detailedImpressionsData);
    }
}

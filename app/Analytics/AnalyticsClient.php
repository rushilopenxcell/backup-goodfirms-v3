<?php

namespace App\Analytics;

use Carbon\Carbon;
use Google\Analytics\Data\V1beta\DateRange;
use Google\Analytics\Data\V1beta\MetricAggregation;
use Google\Analytics\Data\V1beta\MetricType;
use Illuminate\Support\Collection;
use Google\Analytics\Data\V1beta\Metric;
use Illuminate\Contracts\Cache\Repository;
use Google\Analytics\Data\V1beta\Dimension;
use Google\Analytics\Data\V1beta\FilterExpression;
use Google\Analytics\Data\V1beta\RunReportResponse;
use Google\Analytics\Data\V1beta\Client\BetaAnalyticsDataClient;
use Google\Analytics\Data\V1beta\RunReportRequest;
use Symfony\Component\VarDumper\VarDumper;

class AnalyticsClient
{
    protected int $cacheLifeTimeInMinutes = 0;

    public function __construct(
        protected BetaAnalyticsDataClient $service,
        protected Repository $cache,
    ) {
    }

    public function setCacheLifeTimeInMinutes(int $cacheLifeTimeInMinutes): self
    {
        $this->cacheLifeTimeInMinutes = $cacheLifeTimeInMinutes * 60;

        return $this;
    }

    public function get(
        string $propertyId,
        Period $period,
        array $metrics,
        array $dimensions = [],
        int $maxResults = 10,
        array $orderBy = [],
        int $offset = 0,
        ?FilterExpression $dimensionFilter = null,
        bool $keepEmptyRows = false,
        ?FilterExpression $metricFilter = null,
    ): Collection {
        $typeCaster = resolve(TypeCaster::class);

        $runRequest = (new RunReportRequest())
            ->setProperty('properties/' . $propertyId)
            ->setDateRanges([
                $period->toDateRange()->setName('Last_Range')
            ])
            ->setMetrics($this->getFormattedMetrics($metrics))
            ->setDimensions($this->getFormattedDimensions($dimensions))
            ->setLimit($maxResults)
            ->setOffset($offset)
            ->setOrderBys($orderBy)
            ->setDimensionFilter($dimensionFilter)
            ->setKeepEmptyRows($keepEmptyRows)
            ->setMetricFilter($metricFilter);

        $response = $this->runReport($runRequest);

        $row_result = collect();
        $result = collect();

        $result->put('count', $response->getRows()->count());
        $result->put('total_item', $response->getRowCount());

        foreach ($response->getRows() as $row) {
            $rowResult = [];

            foreach ($row->getDimensionValues() as $i => $dimensionValue) {
                $rowResult[$dimensions[$i]] =
                    $typeCaster->castValue($dimensions[$i], $dimensionValue->getValue());
            }

            foreach ($row->getMetricValues() as $i => $metricValue) {
                $rowResult[$metrics[$i]] =
                    $typeCaster->castValue($metrics[$i], $metricValue->getValue());
            }

            $row_result->push($rowResult);
        }

        $result->put('item', $row_result);

        return $result;
    }

    public function getAnalyticsService(): BetaAnalyticsDataClient
    {
        return $this->service;
    }

    public function runReport(RunReportRequest $request): RunReportResponse
    {
        $cacheName = $this->determineCacheName(func_get_args());

        if ($this->cacheLifeTimeInMinutes === 0) {
            $this->cache->forget($cacheName);
        }

        return $this->cache->remember(
            $cacheName,
            $this->cacheLifeTimeInMinutes,
            fn () => $this->service->runReport($request),
        );
    }

    protected function determineCacheName(array $properties): string
    {
        $hash = md5(serialize($properties));

        return "goodfirms-analytics.{$hash}";
    }

    protected function getFormattedMetrics(array $metrics): array
    {
        return collect($metrics)
            ->map(fn ($metric) => new Metric(['name' => $metric]))
            ->toArray();
    }

    protected function getFormattedDimensions(array $dimensions): array
    {
        return collect($dimensions)
            ->map(fn ($dimension) => new Dimension(['name' => $dimension]))
            ->toArray();
    }
}

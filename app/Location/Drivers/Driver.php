<?php

namespace App\Location\Drivers;

use App\Location\Position;
use App\Location\Request;
use App\Location\LocationFluent;
use Illuminate\Support\Arr;

abstract class Driver
{
    /**
     * The fallback driver.
     */
    protected ?Driver $fallback = null;

    /**
     * Append a fallback driver to the end of the chain.
     */
    public function fallback(Driver $handler): void
    {
        if (is_null($this->fallback)) {
            $this->fallback = $handler;
        } else {
            $this->fallback->fallback($handler);
        }
    }

    /**
     * Get a position from the request.
     */
    public function get(Request $request): Position|false
    {
        $data = $this->process($request);

        $position = $this->makePosition();

        // Here we will ensure the location's data we received isn't empty.
        // Some IP location providers will return empty JSON. We want
        // to avoid this, so we can call the next fallback driver.
        if ($data instanceof LocationFluent && ! $this->isEmpty($data)) {
            $position = $this->hydrate($position, $data);

            $position->ip = $request->getIp();
            $position->driver = get_class($this);
        }

        if (! $position->isEmpty()) {
            return $position;
        }

        return $this->fallback ? $this->fallback->get($request) : false;
    }

    public function info(Request $request): Position|array
    {
        $position = $this->get($request);
        if($position && !$position->isEmpty()) {
            return Arr::only($position->toArray(), config('location.info_fields', ['ip', 'location', 'device', 'platform', 'robot']));
        }

        return [];
    }

    /**
     * Attempt to fetch and process the location data from the driver.
     */
    abstract protected function process(Request $request): LocationFluent|false;

    /**
     * Hydrate the Position object with the given location data.
     */
    abstract protected function hydrate(Position $position, LocationFluent $location): Position;

    /**
     * Create a new position instance.
     */
    protected function makePosition(): Position
    {
        return app(config('location.position', Position::class));
    }

    /**
     * Determine if the given fluent data is not empty.
     */
    protected function isEmpty(LocationFluent $data): bool
    {
        return empty(array_filter($data->getAttributes()));
    }
}

<?php

namespace App\Location\Drivers;

use Closure;
use Exception;
use App\Location\Request;
Use Jenssegers\Agent\Agent;
use App\Location\LocationFluent;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\PendingRequest;

abstract class HttpDriver extends Driver
{
    /**
     * The HTTP resolver callback.
     */
    protected static ?Closure $httpResolver = null;

    /**
     * Get the URL for the HTTP request.
     */
    abstract public function url(string $ip): string;

    /**
     * Set the callback used to resolve a pending HTTP request.
     */
    public static function resolveHttpBy(Closure $callback): void
    {
        static::$httpResolver = $callback;
    }

    /**
     * Attempt to fetch and process the location data from the driver.
     */
    public function process(Request $request): LocationFluent|false
    {
        try {
            $response = $this->http()
                ->throw()
                ->acceptJson()
                ->get($this->url($request->getIp()))
                ->json();

            $agent = new Agent();

            $requestInfo = [
                'device' => $agent->deviceType(),
                'platform' => $agent->platform(),
                'robot' => $agent->robot()
            ];

            $response = array_merge($response, $requestInfo);
        } catch (Exception) {
            $response = [];
        }

        return rescue(static fn () => new LocationFluent($response), false, false);
    }

    /**
     * Create a new HTTP request.
     */
    protected function http(): PendingRequest
    {
        $callback = static::$httpResolver ?: static fn ($http) => $http;

        return value($callback, Http::withOptions(
            config('location.http', [
                'timeout' => 3,
                'connect_timeout' => 3,
            ])
        ));
    }
}

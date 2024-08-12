<?php

namespace App\Providers;

use RuntimeException;
use App\Logger\QueryLog;
use Illuminate\Support\ServiceProvider;

class QueryLogServiceProvider extends ServiceProvider
{
    /**
     * @throws RuntimeException
     */
    public function boot(): void
    {
        if(env('QUERY_LOG', false)) {
            new QueryLog;
        }
    }

    public function register(): void
    {
    }
}

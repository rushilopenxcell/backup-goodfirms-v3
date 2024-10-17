<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        'company/visit-profile',
        'software/visit-profile',
        'report/session',
        'report/visit-website',
        'analytics/page/summary',
        'analytics/page/detail'
    ];
}

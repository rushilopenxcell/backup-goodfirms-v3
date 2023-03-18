<?php

namespace App\Http\Middleware\SSO;

use Closure;
use Illuminate\Http\Request;
use App\Http\Middleware\CheckSSO;

class Authenticated
{
    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure $next
     * @param string[] ...$guards
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$guards): mixed
    {
        if (!is_null(CheckSSO::activeGuard()))
            return $next($request);
        else
            return redirect(route('home'))->with(['error' => trans('auth.unauthorised')]);
    }
}

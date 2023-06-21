<?php

namespace App\Http\Middleware\SSO;

use Closure;
use Illuminate\Http\Request;
use App\Http\Middleware\CheckSSO;

class AdminAuthenticated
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
        if (CheckSSO::activeGuard() === 'admin')
            return $next($request);
        else
            return redirect(route('home'))->with(['error' => trans('auth.unauthorised')]);
    }
}

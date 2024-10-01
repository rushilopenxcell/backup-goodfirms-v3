<?php

namespace App\Http\Middleware\SSO;

use Closure;
use Illuminate\Http\Request;
use App\Http\Middleware\CheckSSO;

class VendorAuthenticated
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
        if ((CheckSSO::activeGuard() === 'web') && ((!is_null($user = CheckSSO::user()) && isset($user->type)) && ($user->type === 'company' || $user->type === 'software'))) {
            return $next($request);
        }

        return response()->json(['errors' => "Unauthorized"], 401);
    }
}

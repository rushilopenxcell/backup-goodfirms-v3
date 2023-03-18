<?php

namespace App\Http\Middleware\SSO;

use Closure;
use Illuminate\Http\Request;
use App\Http\Middleware\CheckSSO;

class ReviewerAuthenticated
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
        $guard = CheckSSO::activeGuard();
        if ($guard == 'reviewer')
            return $next($request);
        else {
            if (is_null($guard))
                return redirect(config('global.REVIEWER_LOGIN_URL', 'http://account.goodfirms.local/reviewers/signin') . '?next=' . urlencode(url()->current()));
            else
                return redirect(route('home'))->with(['error' => trans('auth.unauthorised')]);
        }
    }
}

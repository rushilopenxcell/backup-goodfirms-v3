<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class DecodeUrls
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->path() !== $request->decodedPath())
        {
            return redirect($request->decodedPath());
        }

        return $next($request);
    }
}

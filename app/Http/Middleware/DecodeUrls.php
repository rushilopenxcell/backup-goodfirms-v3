<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class DecodeUrls
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->getRequestUri() !== $this->decodedRequestUri($request->getRequestUri()))
        {
            return redirect($this->decodedRequestUri($request->getRequestUri()), 301);
        }

        return $next($request);
    }

    protected function decodedRequestUri(string $requestUri = ''): string
    {
        return str_replace(' ', '+', rawurldecode($requestUri));
    }
}

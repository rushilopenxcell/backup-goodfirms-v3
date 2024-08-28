<?php

namespace App\Exceptions;

use Throwable;
use Illuminate\Support\Arr;
use App\Location\Facades\Location;
use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class Handler extends ExceptionHandler
{
    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {

            if (config('app.debug') === false) {

                $parsedUrl = parse_url(url()->full());
                $parsedUrl['scheme'] = 'http';
                $parsedUrl['host'] = 'goodfirms.local';

                $requestParameters = [
                    'dev-url' => http_build_url($parsedUrl),
                    'url' => url()->full(),
                    'referral-url' => request()?->header('referer', ''),
                    'method' => request()?->getMethod(),
                    'query' => request()?->query(),
                    'body' => request()?->input(),
                    'user-agent' => request()?->header('user-agent')
                ];

                $requestParameters = Arr::collapse([$requestParameters, Location::info()]);

                Log::channel('slack')->debug($this->isHttpException($e) ? $e->getMessage() : 'Server Error', [
                    'error' => [
                        'message' => $e->getMessage(),
                        'exception' => get_class($e),
                        'file' => $e->getFile(),
                        'line' => $e->getLine()
                    ],
                    'request' => $requestParameters
                ]);
            }
        });
    }

    protected function getHttpExceptionView(HttpExceptionInterface $e): ?string
    {
        if (config('app.debug') && !app()->isDownForMaintenance()) {
            return null;
        }

        return parent::getHttpExceptionView($e);
    }
}

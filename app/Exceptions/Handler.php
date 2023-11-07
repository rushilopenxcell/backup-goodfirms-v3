<?php

namespace App\Exceptions;

use Throwable;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response as HttpResponse;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        //
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function render($request, Throwable $e): Response|JsonResponse|HttpResponse
    {
        if($e instanceof NotFoundHttpException) {

            $parsedUrl = parse_url(url()->full());
            $parsedUrl['scheme'] = 'http';
            $parsedUrl['host'] = 'goodfirms.local';

            Log::channel('slack')->debug($this->isHttpException($e) ? $e->getMessage() ?: 'Not Found' : 'Not Found', [
                'request' => [
                    'dev-url' => http_build_url($parsedUrl),
                    'url' => url()->full(),
                    'referral-url' => request()?->header('referer', ''),
                    'code' => $e->getStatusCode(),
                    'method' => request()?->getMethod(),
                    'query' => request()?->query(),
                    'body' => request()?->input(),
                    'user-agent' => request()?->header('user-agent'),
                    'ip-address' => request()?->ip()
                ]
            ]);
        }

        return parent::render($request, $e);
    }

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

                Log::channel('slack')->debug($this->isHttpException($e) ? $e->getMessage() : 'Server Error', [
                    'error' => [
                        'message' => $e->getMessage(),
                        'exception' => get_class($e),
                        'file' => $e->getFile(),
                        'line' => $e->getLine()
                    ],
                    'request' => [
                        'dev-url' => http_build_url($parsedUrl),
                        'url' => url()->full(),
                        'referral-url' => request()?->header('referer', ''),
                        'method' => request()?->getMethod(),
                        'query' => request()?->query(),
                        'body' => request()?->input(),
                        'user-agent' => request()?->header('user-agent'),
                        'ip-address' => request()?->ip()
                    ]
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

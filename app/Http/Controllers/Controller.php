<?php

namespace App\Http\Controllers;

use Illuminate\Support\Arr;
use App\Location\Facades\Location;
use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    /**
     * Saves a variable or an associative array of variables for use inside a template.
     *
     * @param array|string $name A string or an array of data.
     * @param mixed|null $value Value in case $name is a string (which then works as the key).
     *   Unused if $name is an associative array, otherwise serves as the values to $name's keys.
     * @return void
     */
    public function set(string|array $name, mixed $value = null): void
    {
        if (is_array($name)) {
            if (is_array($value)) {
                $data = array_combine($name, $value);
            }
            else {
                $data = $name;
            }
        } else {
            $data = [$name => $value];
        }

        view()->share($data);
    }

    public function sendSlackNotification(string $message = '', array $context = []): void
    {
        $parsedUrl = parse_url(url()->full());
        $parsedUrl['scheme'] = 'http';
        $parsedUrl['host'] = 'goodfirms.local';

        $parameters = [
            'dev-url' => http_build_url($parsedUrl),
            'url' => url()->full(),
            'message' => '',
            'referral-url' => request()?->header('referer', ''),
            'method' => request()?->getMethod(),
            'code' => 404,
            'query' => request()?->query(),
            'body' => request()?->input(),
            'user-agent' => request()?->header('user-agent')
        ];

        $parameters = Arr::collapse([$parameters, Location::info(), $context]);
        Log::channel('slack')->debug($message, ['info' => $parameters]);
    }
}

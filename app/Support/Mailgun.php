<?php

namespace App\Support;

use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\Response;
use GuzzleHttp\Promise\PromiseInterface;

class Mailgun
{
    /**
     * Validate email is real or not
     *
     * @param string $email
     * @return bool
     */
    public static function validate(string $email): bool
    {
        try {
            $response = self::mailgunValidation($email);
        } catch (Exception) {
            return false;
        }

        if ($response->successful()) {

            if (!$response->json('mailbox_verification'))
                return false;

            if ($response->json('is_disposable_address'))
                return false;

            return $response->json('is_valid');
        }

        return false;
    }

    private static function mailgunValidation($email): PromiseInterface|Response
    {
        return Http::withBasicAuth('api', env('MAILGUN_PUBLIC_KEY', ''))
            ->asForm()
            ->post('https://api.mailgun.net/v3/address/validate', [
                'address' => $email
            ]);
    }
}

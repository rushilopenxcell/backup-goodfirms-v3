<?php

namespace App\Rules;

use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\Response;
use GuzzleHttp\Promise\PromiseInterface;
use Illuminate\Contracts\Validation\Rule;

class MailgunEmailValidation implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param $attribute
     * @param $value
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        try {
            $response = $this->mailgunValidation($value);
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

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message(): string
    {
        return trans('validation.mailgun_email');
    }

    private function mailgunValidation($email): PromiseInterface|Response
    {
        return Http::withBasicAuth('api', env('MAILGUN_PUBLIC_KEY', ''))
            ->asForm()
            ->post('https://api.mailgun.net/v3/address/validate', [
                'address' => $email
            ]);
    }
}

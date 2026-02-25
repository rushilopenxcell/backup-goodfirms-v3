<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class BrevoService
{
    protected $client;

    public function __construct()
    {
        $this->client = new Client([
            'base_uri' => 'https://api.brevo.com/v3/',
            'headers'  => [
                'api-key'      => env('BREVO_API_KEY'),
                'Content-Type' => 'application/json',
                'Accept'       => 'application/json'
            ]
        ]);
    }

    /**
     * Add or Update Brevo Contact (recommended API)
     */
    public function addOrUpdateContact($email, $name, $userId, $reviewer = false)
    {
        $payload = [
            "email"   => $email,
            "ext_id"  => (string)$userId,
            "updateEnabled" => true,
            "attributes" => [
                "FIRSTNAME"  => $name,
                "REVIEWER" => $reviewer
            ],
            "listIds" => [intval(env('BREVO_LIST_ID'))]
        ];

        try {
            $response = $this->client->post('contacts', [
                'json' => $payload
            ]);

            return json_decode($response->getBody(), true);

        } catch (\Exception $e) {
            Log::error("Brevo Add/Update Contact Error", [
                "email" => $email,
                "error" => $e->getMessage()
            ]);

            return false;
        }
    }

    /**
     * Update ONLY attributes (optional)
     */
    public function updateContact($email, $attributes)
    {
        try {
            $response = $this->client->put("contacts/$email", [
                'json' => [
                    "attributes" => $attributes
                ]
            ]);

            return json_decode($response->getBody(), true);

        } catch (\Exception $e) {
            Log::error("Brevo Update Contact Error", [
                "email" => $email,
                "error" => $e->getMessage()
            ]);

            return false;
        }
    }
}

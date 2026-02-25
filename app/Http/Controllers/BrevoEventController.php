<?php

namespace App\Http\Controllers;

use App\Http\Middleware\CheckSSO;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class BrevoEventController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'event_name' => 'required|string',
        ]);
        $currentUserEmail = '';
        if (CheckSSO::user() && CheckSSO::user()->email) {
            // Logged-in user
            $identifiers['email_id'] = CheckSSO::user()->email;
        } else if($request->identifiers['email']){
            $identifiers['email_id'] = $request->identifiers['email'];
        } else {
            // Anonymous user (REQUIRED fallback)
            $identifiers['ext_id'] = 'anon_' . uniqid();
        }


        $response = Http::withHeaders([
            'api-key'      => config('services.brevo.key'),
            'Content-Type' => 'application/json',
        ])->post('https://api.brevo.com/v3/events', [
            'event_name' => $request->event_name,
            'identifiers'  => $identifiers,
        ]);

        return response()->json([
            'success' => $response->status() === 204,
        ]);
    }
}

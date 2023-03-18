<?php

namespace App\Traits;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Auth\Events\Registered;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Validator;
use Illuminate\Contracts\Auth\StatefulGuard;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

trait AuthenticatesSocialUsers
{
    use AuthenticatesUsers, RegistersUsers;

    /**
     * Handle a login & registration request to the application.
     *
     * @param Request $request
     * @return RedirectResponse|Response|JsonResponse
     */
    public function socialLogin(Request $request)
    {
        $socialite = Socialite::driver('linkedin')->user();
        $linkedinUser = User::where('social_id', $socialite->id)->first();

        if ($linkedinUser) {
            Auth::login($linkedinUser);

            return $this->sendLoginResponse($request);
        } else {

            $user = [
                'type' => 'none',
                'name' => $socialite->name,
                'email' => $socialite->email,
                'social_id' => $socialite->id,
                'profile_pic' => $socialite->avatar_original
            ];
            $request->query->add($user);
            $request->request->add($user);

            return $this->register($request);
        }
    }

    /**
     * Handle a registration request for the application.
     *
     * @param Request $request
     * @return RedirectResponse|JsonResponse
     */
    public function register(Request $request)
    {
        $validator = $this->validateRegister($request);

        if($validator->fails()) {
            return redirect()->route('login')->withErrors($validator)->withInput();
        }

        event(new Registered($user = $this->create($request->all())));

        $this->guard()->login($user);

        if ($response = $this->registered($request, $user)) {
            return $response;
        }

        return $request->wantsJson()
            ? new JsonResponse([], 201)
            : redirect($this->redirectPath());
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param Request $request
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validateRegister(Request $request)
    {
        return Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'social_id' => ['required', 'string'],
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return User
     */
    protected function create(array $data)
    {
        return User::create([
            'type' => 'none',
            'name' => $data['name'],
            'email' => $data['email'],
            'social_id' => $data['social_id'],
            'profile_pic' => $data['profile_pic']
        ]);
    }

    /**
     * Get the guard to be used during authentication.
     *
     * @return StatefulGuard
     */
    protected function guard()
    {
        return Auth::guard();
    }
}

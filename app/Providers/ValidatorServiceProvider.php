<?php

namespace App\Providers;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;

class ValidatorServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Validator::extend('mailgun_email', 'App\Rules\MailgunEmailValidation@validate', 'Unable to verify the existence of the email.');
        Validator::extend('research_subscription_limit', 'App\Rules\ResearchSubscriptionLimit@validate', 'You have reached the maximum limit to subscribe.');
    }
}

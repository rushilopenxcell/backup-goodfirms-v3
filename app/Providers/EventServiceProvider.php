<?php

namespace App\Providers;

use App\Models\CEOInterview;
use App\Models\User;
use App\Models\ResearchPartner;
use App\Observers\CEOInterviewObserver;
use App\Observers\UserObserver;
use App\Models\BlogSubscription;
use App\Models\ResearchSubscription;
use App\Models\CompanyRecommendation;
use App\Listeners\WelcomeNotification;
use Illuminate\Auth\Events\Registered;
use App\Observers\ResearchPartnerObserver;
use App\Observers\BlogSubscriptionObserver;
use App\Observers\ResearchSubscriptionObserver;
use App\Observers\CompanyRecommendationObserver;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
            WelcomeNotification::class
        ],
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        User::observe(UserObserver::class);
        ResearchSubscription::observe(ResearchSubscriptionObserver::class);
        BlogSubscription::observe(BlogSubscriptionObserver::class);
        CompanyRecommendation::observe(CompanyRecommendationObserver::class);
        CEOInterview::observe(CEOInterviewObserver::class);
        ResearchPartner::observe(ResearchPartnerObserver::class);
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     *
     * @return bool
     */
    public function shouldDiscoverEvents()
    {
        return false;
    }
}

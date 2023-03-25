<?php

namespace App\Providers;

use App\Models\User;
use App\Models\CEOInterview;
use App\Models\ResearchPartner;
use App\Observers\UserObserver;
use App\Models\BlogSubscription;
use App\Models\PodcastSubscriptions;
use App\Models\ResearchSubscription;
use App\Models\CompanyRecommendation;
use Illuminate\Auth\Events\Registered;
use App\Listeners\WelcomeNotification;
use App\Observers\CEOInterviewObserver;
use App\Models\SuccessStorySubscriptions;
use App\Observers\ResearchPartnerObserver;
use App\Observers\BlogSubscriptionObserver;
use App\Observers\PodcastSubscribeObserver;
use App\Observers\ResearchSubscriptionObserver;
use App\Observers\CompanyRecommendationObserver;
use App\Observers\SuccessStorySubscribeObserver;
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
        SuccessStorySubscriptions::observe(SuccessStorySubscribeObserver::class);
        PodcastSubscriptions::observe(PodcastSubscribeObserver::class);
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

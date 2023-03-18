<?php

namespace App\Observers;

use App\Models\BlogSubscription;
use Illuminate\Support\Facades\Notification;
use App\Notifications\BlogSubscriptionEmail;
use App\Notifications\BlogSubscriptionInformEmail;

class BlogSubscriptionObserver
{
    /**
     * Handle the ResearchSubscription "created" event.
     *
     * @param BlogSubscription $blogSubscription
     * @return void
     */
    public function created(BlogSubscription $blogSubscription)
    {
        $blogSubscription->notify(new BlogSubscriptionEmail($blogSubscription));

        Notification::route('mail', config('global.mail_addresses.BlogSubscription', 'info@goodfirms.co'))
            ->notify(new BlogSubscriptionInformEmail($blogSubscription));
    }
}

<?php

namespace App\Observers;

use App\Notifications\Admin\PodcastSubscriptionRequested;
use App\Notifications\User\PodcastSubscriptionRequestSubmitted;
use Illuminate\Support\Facades\Notification;
use App\Models\PodcastSubscriptions;

class PodcastSubscribeObserver
{
    /**
     * Handle the podcastSubscriptions "created" event.
     *
     * @param PodcastSubscriptions $PodcastSubscriptions
     * @return void
     */
    public function created(PodcastSubscriptions $PodcastSubscriptions)
    {
        $PodcastSubscriptions->notify(new PodcastSubscriptionRequestSubmitted($PodcastSubscriptions));

        Notification::route('mail', config('global.mail_addresses.PodcastSubscription', 'info@goodfirms.co'))
            ->notify(new PodcastSubscriptionRequested($PodcastSubscriptions));
    }
}

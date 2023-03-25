<?php

namespace App\Observers;

use App\Notifications\Admin\SuccessStorySubscriptionRequested;
use App\Notifications\User\SuccessStorySubscriptionRequestSubmitted;
use Illuminate\Support\Facades\Notification;
use App\Models\SuccessStorySubscriptions;

class SuccessStorySubscribeObserver
{
    /**
     * Handle the SuccessStorySubscriptions "created" event.
     *
     * @param SuccessStorySubscriptions $SuccessStorySubscriptions
     * @return void
     */
    public function created(SuccessStorySubscriptions $SuccessStorySubscriptions)
    {
        $SuccessStorySubscriptions->notify(new SuccessStorySubscriptionRequestSubmitted($SuccessStorySubscriptions));

        Notification::route('mail', config('global.mail_addresses.SuccessStorySubscriptions', 'info@goodfirms.co'))
            ->notify(new SuccessStorySubscriptionRequested($SuccessStorySubscriptions));
    }
}

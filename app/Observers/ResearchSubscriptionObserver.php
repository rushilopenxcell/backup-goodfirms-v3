<?php

namespace App\Observers;

use App\Models\ResearchSubscription;
use App\Notifications\ResearchSubscriptionEmail;
use App\Notifications\ResearchSubscriptionInformEmail;
use Illuminate\Support\Facades\Notification;

class ResearchSubscriptionObserver
{
    /**
     * Handle the ResearchSubscription "created" event.
     *
     * @param ResearchSubscription $researchSubscription
     * @return void
     */
    public function created(ResearchSubscription $researchSubscription)
    {
        $researchSubscription->notify(new ResearchSubscriptionEmail($researchSubscription));

        Notification::route('mail', config('global.mail_addresses.ResearchSubscription', 'info@goodfirms.co'))
            ->notify(new ResearchSubscriptionInformEmail($researchSubscription));
    }
}

<?php

namespace App\Observers;

use App\Models\ResearchPartner;
use App\Notifications\Admin\ResearchPartnerRequest;
use App\Notifications\ResearchPartnerEmail;
use Illuminate\Support\Facades\Notification;

class ResearchPartnerObserver
{
    /**
     * Handle the ResearchPartner "created" event.
     *
     * @param ResearchPartner $researchPartner
     * @return void
     */
    public function created(ResearchPartner $researchPartner)
    {
        $researchPartner->notify(new ResearchPartnerEmail());

        Notification::route('mail', config('global.mail_addresses.ResearchPartner', 'info@goodfirms.co'))
            ->notify(new ResearchPartnerRequest($researchPartner));
    }
}

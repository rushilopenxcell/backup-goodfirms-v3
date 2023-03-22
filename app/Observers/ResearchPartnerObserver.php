<?php

namespace App\Observers;

use App\Models\ResearchPartner;
use App\Notifications\ResearchPartnerEmail;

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
        $researchPartner->notify(new ResearchPartnerEmail($researchPartner));
    }
}

<?php

namespace App\Observers;

use App\Models\CompanyProfile;
use App\Models\Software;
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

        if (isset($CEOInterview->company_profile_id) && $CEOInterview->organization == 'company') {
            $company = CompanyProfile::where('id', $CEOInterview->company_profile_id)->first();
            $organizationName = $company->company_name;
            $organizationSlug = $company->slug;
        }
        if (isset($CEOInterview->software_id) && $CEOInterview->organization == 'software') {
            $software = Software::where('_id', $CEOInterview->software_id)->first();
            $organizationName = $software->name;
            $organizationSlug = $software->slug;
        }
        Notification::route('mail', config('global.mail_addresses.SuccessStorySubscriptions', 'info@goodfirms.co'))
            ->notify(new SuccessStorySubscriptionRequested($SuccessStorySubscriptions,$organizationName, $organizationSlug));
    }
}

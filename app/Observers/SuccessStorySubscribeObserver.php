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

        if (isset($SuccessStorySubscriptions->company_profile_id) && $SuccessStorySubscriptions->organization == 'company') {
            $company = CompanyProfile::where('id', $SuccessStorySubscriptions->company_profile_id)->first();
            $organizationName = $company->company_name;
            $organizationSlug = $company->slug;
        }
        if (isset($SuccessStorySubscriptions->software_id) && $SuccessStorySubscriptions->organization == 'software') {
            $software = Software::where('_id', $SuccessStorySubscriptions->software_id)->first();
            $organizationName = $software->name;
            $organizationSlug = $software->slug;
        }
        Notification::route('mail', config('global.mail_addresses.SuccessStorySubscriptions', 'info@goodfirms.co'))
            ->notify(new SuccessStorySubscriptionRequested($SuccessStorySubscriptions,$organizationName, $organizationSlug));
    }
}

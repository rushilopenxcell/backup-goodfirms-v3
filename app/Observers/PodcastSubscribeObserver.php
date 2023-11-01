<?php

namespace App\Observers;

use App\Models\CompanyProfile;
use App\Models\Software;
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

        if (isset($PodcastSubscriptions->company_profile_id) && $PodcastSubscriptions->organization == 'company') {
            $company = CompanyProfile::where('id', $PodcastSubscriptions->company_profile_id)->first();
            $organizationName = $company->company_name;
            $organizationSlug = $company->slug;
        }
        if (isset($PodcastSubscriptions->software_id) && $PodcastSubscriptions->organization == 'software') {
            $software = Software::where('_id', $PodcastSubscriptions->software_id)->first();
            $organizationName = $software->name;
            $organizationSlug = $software->slug;
        }
        Notification::route('mail', config('global.mail_addresses.PodcastSubscription', 'info@goodfirms.co'))
            ->notify(new PodcastSubscriptionRequested($PodcastSubscriptions,$organizationName, $organizationSlug));
    }
}

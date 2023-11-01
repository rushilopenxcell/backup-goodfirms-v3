<?php

namespace App\Observers;

use App\Models\CompanyProfile;
use App\Models\Software;
use App\Notifications\Admin\CEOInterviewRequested;
use App\Notifications\User\CEOInterviewRequestSubmitted;
use Illuminate\Support\Facades\Notification;
use App\Models\CEOInterview;

class CEOInterviewObserver
{
    /**
     * Handle the CEOInterview "created" event.
     *
     * @param CEOInterview $CEOInterview
     * @return void
     */
    public function created(CEOInterview $CEOInterview)
    {
        $CEOInterview->notify(new CEOInterviewRequestSubmitted($CEOInterview));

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
        Notification::route('mail', config('global.mail_addresses.CEOInterview', 'info@goodfirms.co'))
            ->notify(new CEOInterviewRequested($CEOInterview,$organizationName, $organizationSlug));
    }
}

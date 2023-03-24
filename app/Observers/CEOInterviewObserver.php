<?php

namespace App\Observers;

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

        Notification::route('mail', config('global.mail_addresses.CEOInterview', 'info@goodfirms.co'))
            ->notify(new CEOInterviewRequested($CEOInterview));
    }
}

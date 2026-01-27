<?php

namespace App\Observers;

use App\Mail\Admin\ServiceEnquirySubmitted as AdminMail;
use App\Mail\User\ServiceEnquirySubmitted as UserMail;
use App\Models\CompanyRecommendation;
use Illuminate\Support\Facades\Mail;

class CompanyRecommendationObserver
{
    /**
     * Handle the CompanyRecommendation "created" event.
     *
     * @param CompanyRecommendation $companyRecommendation
     * @return void
     */
    public function created(CompanyRecommendation $companyRecommendation)
    {
        Mail::to($companyRecommendation->email)->send(new UserMail($companyRecommendation));
        Mail::to("bastian@goodfirms.co")->cc("info@goodfirms.co")->send(new AdminMail($companyRecommendation));
    }

    /**
     * Handle the CompanyRecommendation "updated" event.
     *
     * @param CompanyRecommendation $companyRecommendation
     * @return void
     */
    public function updated(CompanyRecommendation $companyRecommendation)
    {
        //
    }

    /**
     * Handle the CompanyRecommendation "deleted" event.
     *
     * @param CompanyRecommendation $companyRecommendation
     * @return void
     */
    public function deleted(CompanyRecommendation $companyRecommendation)
    {
        //
    }

    /**
     * Handle the CompanyRecommendation "restored" event.
     *
     * @param CompanyRecommendation $companyRecommendation
     * @return void
     */
    public function restored(CompanyRecommendation $companyRecommendation)
    {
        //
    }

    /**
     * Handle the CompanyRecommendation "force deleted" event.
     *
     * @param CompanyRecommendation $companyRecommendation
     * @return void
     */
    public function forceDeleted(CompanyRecommendation $companyRecommendation)
    {
        //
    }
}

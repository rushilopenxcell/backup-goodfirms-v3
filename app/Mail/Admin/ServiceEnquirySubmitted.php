<?php

namespace App\Mail\Admin;

use App\Models\CompanyRecommendation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ServiceEnquirySubmitted extends Mailable
{
    use Queueable, SerializesModels;

    protected CompanyRecommendation $enquiry;

    /**
     * Create a new message instance.
     *
     * @param CompanyRecommendation $enquiry
     */
    public function __construct(CompanyRecommendation $enquiry)
    {
        $this->enquiry = $enquiry;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.admin.service-enquiry-submitted')
            ->from($this->enquiry->email, 'GoodFirms Shortlist')
            ->subject('Inquiry for Get Personalized Shortlist')
            ->with('enquiry', $this->enquiry);
    }
}

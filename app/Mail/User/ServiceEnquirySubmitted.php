<?php

namespace App\Mail\User;

use App\Models\CompanyRecommendation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ServiceEnquirySubmitted extends Mailable
{
    use Queueable, SerializesModels;

    protected $name = '';
    protected $position = '';
    protected $email = '';
    protected $phone = '';
    protected $category = '';
    protected $budget = '';
    protected $projectDescription = '';

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(CompanyRecommendation $enquiry)
    {
        $this->name = $enquiry->first_name . ' ' . $enquiry->last_name ?? "";
        $this->position = $enquiry->job_title . ', ' . $enquiry->company_name ?? "";
        $this->email = $enquiry->email ?? "";
        $this->phone = $enquiry->phone_number ?? "";
        $this->category = $enquiry->category->name ?? "";
        $this->budget = $enquiry->budget ?? "";
        $this->projectDescription = $enquiry->project_description ?? "";
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.user.service-enquiry-submitted')->subject('Thanks for submitting your request for a personalised company shortlist on GoodFirms')->with('name', $this->name)->with('position', $this->position)->with('email', $this->email)->with('phone', $this->phone)->with('category', $this->category)->with('budget', $this->budget)->with('projectDescription', $this->projectDescription);
    }
}

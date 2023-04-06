<?php

namespace App\Mail\HelpCenter\Sponsorship;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Symfony\Component\Mime\Email;

class SponsorshipCancellationRequest extends Mailable
{
    use Queueable, SerializesModels;

    public $helpCenterFormData;
    public $organizationName;
    public $organizationSlug;
    public $sponsorshipCategory;

    /**
     * Create a new message instance.
     *
     * @return void
     */

    public function __construct($helpCenterFormData, $organizationName, $organizationSlug, $sponsorshipCategory)
    {
        $this->helpCenterFormData = $helpCenterFormData;
        $this->organizationName = isset($organizationName) ? $organizationName : '';
        $this->organizationSlug = isset($organizationSlug) ? $organizationSlug : '';
        $this->sponsorshipCategory = isset($sponsorshipCategory) ? $sponsorshipCategory : '';
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $this->from($this->helpCenterFormData->email ?? env('MAIL_FROM_ADDRESS'))
            ->subject('Cancellation Request - Please cancel my sponsorship on GoodFirms.')
            ->view('emails.help-center.sponsorship.sponsorship-cancellation-request')
            ->with('helpCenterFormData')->with('organizationName')->with('organizationSlug')->with('sponsorshipCategory');
        $this->withSymfonyMessage(function (Email $message) {
            $message->getHeaders()->addTextHeader('X-Mailgun-Track', 'no');
        });
        return $this;
    }
}

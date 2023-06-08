<?php

namespace App\Mail\HelpCenter\Company;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Symfony\Component\Mime\Email;

class ChangeServicesAndOfferings extends Mailable
{
    use Queueable, SerializesModels;

    public $helpCenterFormData;
    public $organizationName;
    public $organizationSlug;

    /**
     * Create a new message instance.
     *
     * @return void
     */

    public function __construct($helpCenterFormData, $organizationName, $organizationSlug)
    {
        $this->helpCenterFormData = $helpCenterFormData;
        $this->organizationName = isset($organizationName) ? $organizationName : '';
        $this->organizationSlug = isset($organizationSlug) ? $organizationSlug : '';
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $this->from(env('MAIL_FROM_ADDRESS', 'no-reply@goodfirms.email'))
            ->subject('Edit Service Listing Profile - Change Services & Offerings')
            ->view('emails.help-center.company.change-services-and-offerings')
            ->with('helpCenterFormData')->with('organizationName')->with('organizationSlug');
        $this->withSymfonyMessage(function (Email $message) {
            $message->getHeaders()->addTextHeader('X-Mailgun-Track', 'no');
        });
        return $this;
    }
}

<?php

namespace App\Mail\HelpCenter\Sponsorship;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;
use Symfony\Component\Mime\Email;

class SponsorshipCancellationRequest extends Mailable
{
    use Queueable, SerializesModels;

    public $helpCenterFormData;
    public string $organizationName;
    public string $organizationSlug;
    public string $sponsorshipCategory;

    /**
     * Create a new message instance.
     *
     * @return void
     */

    public function __construct($helpCenterFormData, string $organizationName = '', string $organizationSlug = '', string $sponsorshipCategory = '')
    {
        $this->helpCenterFormData = $helpCenterFormData;
        $this->organizationName = $organizationName;
        $this->organizationSlug = $organizationSlug;
        $this->sponsorshipCategory = $sponsorshipCategory;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from(env('MAIL_FROM_ADDRESS', 'no-reply@goodfirms.email'), $this->helpCenterFormData->fullName ?? $this->organizationName)
            ->replyTo($this->helpCenterFormData->email ?? env('MAIL_FROM_ADDRESS', 'no-reply@goodfirms.email'))
            ->subject('Cancellation Request - Please cancel my sponsorship on GoodFirms.')
            ->view('emails.help-center.sponsorship.sponsorship-cancellation-request')
            ->with('helpCenterFormData')
            ->with('organizationName')
            ->with('organizationSlug')
            ->with('sponsorshipCategory')
            ->withSymfonyMessage(function (Email $message) {
                $message->getHeaders()
                    ->addTextHeader('X-Mailgun-Track', 'no')
                    ->addTextHeader('X-Entity-Ref-ID', Str::uuid());
            });
    }
}

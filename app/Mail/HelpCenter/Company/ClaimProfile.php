<?php

namespace App\Mail\HelpCenter\Company;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;
use Symfony\Component\Mime\Email;

class ClaimProfile extends Mailable
{
    use Queueable, SerializesModels;

    public $helpCenterFormData;
    public string $organizationName;
    public string $organizationSlug;

    /**
     * Create a new message instance.
     *
     * @return void
     */

    public function __construct($helpCenterFormData, string $organizationName = '', string $organizationSlug = '')
    {
        $this->helpCenterFormData = $helpCenterFormData;
        $this->organizationName = $organizationName;
        $this->organizationSlug = $organizationSlug;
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
            ->subject('Claim Profile - Interested in claiming a Goodfirms service listing profile!')
            ->view('emails.help-center.company.claim-profile')
            ->with('helpCenterFormData')
            ->with('organizationName')
            ->with('organizationSlug')
            ->withSymfonyMessage(function (Email $message) {
                $message->getHeaders()
                    ->addTextHeader('X-Mailgun-Track', 'no')
                    ->addTextHeader('X-Entity-Ref-ID', Str::uuid());
            });
    }
}

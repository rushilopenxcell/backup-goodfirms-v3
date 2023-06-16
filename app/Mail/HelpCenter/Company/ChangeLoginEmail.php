<?php

namespace App\Mail\HelpCenter\Company;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;
use Symfony\Component\Mime\Email;

class ChangeLoginEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $helpCenterFormData;
    public string $organizationName;
    public string $organizationSlug;

    /**
     * Create a new message instance.
     *
     * @param $helpCenterFormData
     * @param string $organizationName
     * @param string $organizationSlug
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
            ->subject('Change username - Request to change the username of our service listing profile.')
            ->view('emails.help-center.company.change-login-email')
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

<?php

namespace App\Mail\HelpCenter\FeaturedPartners;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Symfony\Component\Mime\Email;

class FeaturedGoodbox extends Mailable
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
        $this->from($this->helpCenterFormData->email  ?? env('MAIL_FROM_ADDRESS'))
            ->subject('Goodbox related queries - Interested in embedding GoodBox on our website!')
            ->view('emails.help-center.featuredPartners.featured-goodbox')
            ->with('helpCenterFormData')->with('organizationName')->with('organizationSlug');
        $this->withSymfonyMessage(function (Email $message) {
            $message->getHeaders()->addTextHeader('X-Mailgun-Track', 'no');
        });
        return $this;
    }
}

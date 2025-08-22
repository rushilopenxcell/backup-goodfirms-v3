<?php

namespace App\Mail\HelpCenter;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Symfony\Component\Mime\Email;

class ThankYouForReaching extends Mailable
{
    use Queueable, SerializesModels;

    private $helpCenter;
    /**
     * Create a new message instance.
     *
     * @return void
     */

    public function __construct($helpCenter)
    {
        $this->helpCenter = $helpCenter;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        if (in_array($this->helpCenter->type, ['listing-edit-profile', 'listing-claim-profile', 'listing-activation-status', 'listing-change-username', 'change-company-services', 'software-edit-profile', 'software-listing-claim-profile', 'software-listing-activation-status', 'software-listing-change-username','general-contact-form'])) {
            $this->from('listing@goodfirms.com', 'GoodFirms');
        }

        $this->subject('Your help center request at GoodFirms has been received')
            ->view('emails.help-center.thank-you-for-reaching-out-to-us');
        $this->withSymfonyMessage( function (Email $message) {
            $message->getHeaders()->addTextHeader( 'X-Mailgun-Track', 'no');
        });

        return $this;
    }
}

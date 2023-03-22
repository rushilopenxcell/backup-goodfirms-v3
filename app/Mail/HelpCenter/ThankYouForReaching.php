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
    /**
     * Create a new message instance.
     *
     * @return void
     */

    public function __construct()
    {
        //
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $this->subject('Your help center request at GoodFirms has been received')
            ->view('emails.help-center.thank-you-for-reaching-out-to-us');
        $this->withSymfonyMessage( function (Email $message) {
            $message->getHeaders()->addTextHeader( 'X-Mailgun-Track', 'no');
        });
        return $this;
    }
}

<?php

namespace App\Mail\Research;

use App\Mail\HelpCenter\Reviews\ReviewEditRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Symfony\Component\Mime\Email;

class Participation extends Mailable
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
        $this->subject('Thank you for joining our research partner program!')
            ->view('emails.user.research.participation');
        $this->withSymfonyMessage( function (Email $message) {
            $message->getHeaders()->addTextHeader( 'X-Mailgun-Track', 'no');
        });
        return $this;
    }
}

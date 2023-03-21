<?php

namespace App\Mail\Blog;

use App\Mail\HelpCenter\Reviews\ReviewEditRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Symfony\Component\Mime\Email;

class BlogSubscribe extends Mailable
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
        $this->subject('Welcome to GoodFirms: Thanks For Subscribing Us')
            ->view('emails.user.blog.subscribe');
        $this->withSymfonyMessage( function (Email $message) {
            $message->getHeaders()->addTextHeader( 'X-Mailgun-Track', 'no');
        });
        return $this;
    }
}

<?php

namespace App\Mail\Blog;

use App\Mail\HelpCenter\Reviews\ReviewEditRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Symfony\Component\Mime\Email;

class BlogSubscribeAdd extends Mailable
{
    use Queueable, SerializesModels;
    public $subscriptionEmail;

    /**
     * Create a new message instance.
     *
     * @return void
     */

    public function __construct($subscriptionEmail)
    {
        $this->subscriptionEmail   = $subscriptionEmail;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $this->subject('New subscriber is added in GoodFirms')
            ->view('emails.user.blog.subscribe-add')
            ->with('subscriptionEmail');
        $this->withSymfonyMessage( function (Email $message) {
            $message->getHeaders()->addTextHeader( 'X-Mailgun-Track', 'no');
        });
        return $this;
    }
}

<?php

namespace App\Notifications;

use App\Models\BlogSubscription;
use Illuminate\Bus\Queueable;
use Symfony\Component\Mime\Email;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class BlogSubscriptionInformEmail extends Notification implements ShouldQueue
{
    use Queueable;

    private $blogSubscription = [];

    public function __construct(BlogSubscription $blogSubscription)
    {
        $this->blogSubscription = $blogSubscription;
    }

    /**
     * Get the notification's channels.
     *
     * @return array|string
     */
    public function via(): array|string
    {
        return ['mail'];
    }

    /**
     * Build the mail representation of the notification.
     *
     * @return MailMessage
     */
    public function toMail(): MailMessage
    {
        return (new MailMessage)
            ->from(config('global.mail_addresses.BlogSubscription', 'info@goodfirms.co'), 'Goodfirms Blog')
            ->subject('New subscriber is added in GoodFirms')
            ->view('emails.admin.blog.subscribe', ['blogSubscription' => $this->blogSubscription])
            ->withSymfonyMessage(function (Email $message) {
                $message->getHeaders()->addTextHeader( 'X-Mailgun-Track', 'no');
            });
    }
}

<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Symfony\Component\Mime\Email;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class ResearchPartnerEmail extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct()
    {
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
            ->from(config('global.mail_addresses.ResearchPartner', 'info@goodfirms.co'), 'GoodFirms Research')
            ->subject('Thank you for joining our research partner program!')
            ->view('emails.user.research.participation')
            ->withSymfonyMessage(function (Email $message) {
                $message->getHeaders()->addTextHeader( 'X-Mailgun-Track', 'no');
            });
    }
}

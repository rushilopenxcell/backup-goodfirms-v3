<?php

namespace App\Notifications;

use App\Models\ResearchSubscription;
use Illuminate\Bus\Queueable;
use Symfony\Component\Mime\Email;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class ResearchSubscriptionInformEmail extends Notification implements ShouldQueue
{
    use Queueable;

    private $researchSubscription = [];

    public function __construct(ResearchSubscription $researchSubscription)
    {
        $this->researchSubscription = $researchSubscription;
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
            ->from(config('global.mail_addresses.ResearchSubscription', 'info@goodfirms.co'), 'Goodfirms Research')
            ->subject('New subscriber is added in GoodFirms')
            ->view('emails.research-subscription-inform', ['researchSubscription' => $this->researchSubscription])
            ->withSymfonyMessage(function (Email $message) {
                $message->getHeaders()->addTextHeader( 'X-Mailgun-Track', 'no');
            });
    }
}

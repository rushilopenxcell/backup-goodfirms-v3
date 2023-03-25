<?php

namespace App\Notifications\Admin;

use App\Models\SuccessStorySubscriptions;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Symfony\Component\Mime\Email;

class SuccessStorySubscriptionRequested extends Notification implements ShouldQueue
{
    use Queueable;

    protected SuccessStorySubscriptions $SuccessStorySubscriptions;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(SuccessStorySubscriptions $SuccessStorySubscriptions)
    {
        $this->SuccessStorySubscriptions = $SuccessStorySubscriptions;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->from(config('global.mail_addresses.PodcastSubscription', 'info@goodfirms.co'), 'Goodfirms Success Story Subscription')
            ->subject('New Success Story Subscription Request Submitted')
            ->view('emails.admin.success-story-subscription-requested', ['successStorySubscription' => $this->SuccessStorySubscriptions])
            ->withSymfonyMessage(function (Email $message) {
                $message->getHeaders()->addTextHeader( 'X-Mailgun-Track', 'no');
            });
    }
}

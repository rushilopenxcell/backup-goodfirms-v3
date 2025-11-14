<?php

namespace App\Notifications\Admin;

use App\Models\PodcastSubscriptions;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Symfony\Component\Mime\Email;

class PodcastSubscriptionRequested extends Notification implements ShouldQueue
{
    use Queueable;

    protected PodcastSubscriptions $PodcastSubscriptions;
    public string $organizationName;
    public string $organizationSlug;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(PodcastSubscriptions $PodcastSubscriptions,string $organizationName = '', string $organizationSlug = '')
    {
        $this->PodcastSubscriptions = $PodcastSubscriptions;
        $this->organizationName = $organizationName;
        $this->organizationSlug = $organizationSlug;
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
            ->from($this->PodcastSubscriptions->email, 'Goodfirms Podcast Subscription')
            ->subject('New Podcast Subscription Request Submitted')
            ->view('emails.admin.podcast-subscription-requested', ['podcastSubscription' => $this->PodcastSubscriptions,'organizationName' => $this->organizationName,'organizationSlug' => $this->organizationSlug])
            ->withSymfonyMessage(function (Email $message) {
                $message->getHeaders()->addTextHeader( 'X-Mailgun-Track', 'no');
            });
    }
}

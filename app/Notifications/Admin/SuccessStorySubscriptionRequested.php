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
    public string $organizationName;
    public string $organizationSlug;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(SuccessStorySubscriptions $SuccessStorySubscriptions,string $organizationName = '', string $organizationSlug = '')
    {
        $this->SuccessStorySubscriptions = $SuccessStorySubscriptions;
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
            ->from($this->SuccessStorySubscriptions->email, 'GoodFirms Success Story Subscription')
            ->subject('New Success Story Subscription Request Submitted')
            ->view('emails.admin.success-story-subscription-requested', ['successStorySubscription' => $this->SuccessStorySubscriptions,'organizationName' => $this->organizationName,'organizationSlug' => $this->organizationSlug])
            ->withSymfonyMessage(function (Email $message) {
                $message->getHeaders()->addTextHeader( 'X-Mailgun-Track', 'no');
            });
    }
}

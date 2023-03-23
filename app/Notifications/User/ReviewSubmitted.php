<?php

namespace App\Notifications\User;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReviewSubmitted extends Notification
{
    use Queueable;

    public $name, $organization, $slug;
    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($name, $organization, $slug)
    {
        $this->name = $name;
        $this->organization = $organization;
        $this->slug = $slug;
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
        return (new MailMessage())
            ->subject('Thank you for submitting your review at GoodFirms!')
            ->view('emails.user.review-submitted', ['name' => $this->name, 'organization' => $this->organization, 'slug' => $this->slug]);
    }
}

<?php

namespace App\Notifications\Admin;

use App\Models\Review;
use App\Models\SoftwareReview;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReviewSubmitted extends Notification
{
    use Queueable;

    public Review|SoftwareReview $review;

    /**
     * Create a new notification instance.
     *
     * @param Review|SoftwareReview $review
     */
    public function __construct(Review|SoftwareReview $review)
    {
        $this->review = $review;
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
        /*return (new MailMessage)
                    ->line('The introduction to the notification.')
                    ->action('Notification Action', url('/'))
                    ->line('Thank you for using our application!');*/
        if ($this->review instanceof SoftwareReview)
        {
            $organization = $this->review->software_name ?? '';
        }
        else
        {
            $organization = $this->review->company? $this->review->company->company_name : '';
        }

        return (new MailMessage())
            ->from($this->review->client_email, 'Goodfirms Reviews')
            ->subject('New guest review submitted by ' . $this->review->client_name)
            ->view('emails.admin.review-submitted', ['name' => $this->review->client_name, 'organization' => $organization]);
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}

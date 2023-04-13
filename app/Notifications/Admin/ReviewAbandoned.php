<?php

namespace App\Notifications\Admin;

use App\Models\Review;
use App\Models\SoftwareReview;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReviewAbandoned extends Notification
{
    use Queueable;

    protected Review|SoftwareReview $review;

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
        $organization = $this->review instanceof Review? ($this->review->company? $this->review->company->company_name : '') : $this->review->software_name;
        return (new MailMessage())->from($this->review->client_email)->subject('Review Abandoned!')
            ->view('emails.admin.review-abandoned', ['review' => $this->review, 'organization' => $organization]);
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

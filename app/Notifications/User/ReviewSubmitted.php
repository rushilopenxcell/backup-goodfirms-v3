<?php

namespace App\Notifications\User;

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
        if ($this->review instanceof SoftwareReview)
        {
            $slug = url('/software/' . $this->review->software_slug);
            $adminEmail = config('global.mail_addresses.ReviewSubmission.software', 'reviews@goodfirms.com');
            $organization = $this->review->software_name ?? '';
        }
        else
        {
            $slug = $this->review->company? url('/company/' . $this->review->company->slug) : "";
            $adminEmail = config('global.mail_addresses.ReviewSubmission.service', 'reviews@goodfirms.com'); //eric@goodfirms.com
            $organization = $this->review->company? $this->review->company->company_name : '';
        }


        return (new MailMessage())
            ->from($adminEmail, 'Goodfirms Reviews')
            ->subject('Thank you for submitting your review at Goodfirms!')
            ->view('emails.user.review-submitted', ['name' => $this->review->client_name, 'organization' => $organization, 'slug' => $slug]);
    }
}

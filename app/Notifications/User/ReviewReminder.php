<?php

namespace App\Notifications\User;

use App\Models\Review;
use App\Models\SoftwareReview;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use function Composer\Autoload\includeFile;

class ReviewReminder extends Notification
{
    use Queueable;

    protected Review|SoftwareReview $review;
    protected string $fromEmail;

    /**
     * Create a new notification instance.
     *
     * @param Review|SoftwareReview $review
     */
    public function __construct(Review|SoftwareReview $review, $fromEmail)
    {
        $this->review = $review;
        $this->fromEmail = $fromEmail;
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
        $url = $this->review instanceof Review ? route('companyRatingForm', ['id' => $this->review->id]) : route('software.review.ratingForm', ['id' => $this->review->_id]);
        return (new MailMessage())->from($this->fromEmail, 'GoodFirms - Reviews')->subject('Forgot to finish your review for ' . $organization . ' ?')
            ->view('emails.user.review-reminder', ['review' => $this->review, 'url' => $url, 'organization' => $organization]);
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

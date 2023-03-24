<?php

namespace App\Notifications\Admin;

use App\Models\CEOInterview;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Symfony\Component\Mime\Email;

class CEOInterviewRequested extends Notification implements ShouldQueue
{
    use Queueable;

    protected CEOInterview $CEOInterview;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(CEOInterview $CEOInterview)
    {
        $this->CEOInterview = $CEOInterview;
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
            ->from(config('global.mail_addresses.CEOInterview', 'info@goodfirms.co'), 'Goodfirms CEO Interviews')
            ->subject('New CEO Interview Request Submitted')
            ->view('emails.admin.ceo-interview-requested', ['CEOInterview' => $this->CEOInterview])
            ->withSymfonyMessage(function (Email $message) {
                $message->getHeaders()->addTextHeader( 'X-Mailgun-Track', 'no');
            });
    }
}

<?php

namespace App\Notifications\Admin;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Symfony\Component\Mime\Email;

class ResearchPartnerRequest extends Notification
{
    use Queueable;

    private $researchPartner;
    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($researchPartner)
    {
        $this->researchPartner = $researchPartner;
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
            ->from($this->researchPartner->email, 'Goodfirms Research')
            ->subject('New research partner is added in Goodfirms')
            ->view('emails.admin.research-partner', ['researchPartner' => $this->researchPartner])
            ->withSymfonyMessage(function (Email $message) {
                $message->getHeaders()->addTextHeader( 'X-Mailgun-Track', 'no');
            });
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

<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Lang;
use Symfony\Component\Mime\Email;

class WelcomeEmail extends Notification
{
    /**
     * The callback that should be used to create the verify email URL.
     *
     * @var \Closure|null
     */
    public string $name;

    /**
     * The callback that should be used to build the mail message.
     *
     * @var \Closure|null
     */
    public string $image;

    public function __construct($name, $image)
    {
        $this->name = $name;
        $this->image = $image;
    }

    /**
     * Get the notification's channels.
     *
     * @param  mixed  $notifiable
     * @return array|string
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Build the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject(Lang::get('Welcome to :name ', ['name' => config('app.name')]) . $this->name)
            ->view('emails.welcome-user', [
                'name' => $this->name,
                'image' => $this->image
            ])->withSymfonyMessage(function (Email $message) {
                $message->getHeaders()->addTextHeader( 'X-Mailgun-Track', 'no');
            });
    }
}

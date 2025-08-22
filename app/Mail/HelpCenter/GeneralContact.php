<?php

namespace App\Mail\HelpCenter;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;
use Symfony\Component\Mime\Email;

class GeneralContact extends Mailable
{
    use Queueable, SerializesModels;
    public object $helpCenterFormData;

    /**
     * Create a new message instance.
     */
    public function __construct($helpCenterFormData)
    {
        $this->helpCenterFormData = $helpCenterFormData;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(
                env('MAIL_FROM_ADDRESS', 'no-reply@goodfirms.email'),
                $this->helpCenterFormData->fullName
            ),
            replyTo:['address' => $this->helpCenterFormData->email ?? env('MAIL_FROM_ADDRESS', 'no-reply@goodfirms.email')],
            subject: 'General Contact'
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.help-center.general-contact',
            with: ['helpCenterFormData' => $this->helpCenterFormData],
        );
    }

    /**
     * Build the message.
     */
    public function build(): static
    {
        return $this->withSymfonyMessage(function (Email $message) {
            $message->getHeaders()
                ->addTextHeader('X-Mailgun-Track', 'no')
                ->addTextHeader('X-Entity-Ref-ID', Str::uuid());
        });
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}

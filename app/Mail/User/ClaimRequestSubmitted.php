<?php

namespace App\Mail\User;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ClaimRequestSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    protected $firstName;
    protected $companyLogo;
    protected $companyName;
    protected $type;
    protected $slug;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($firstName,$companyLogo,$companyName,$type,$slug)
    {
        $this->firstName   = $firstName;
        $this->companyLogo = $companyLogo;
        $this->companyName = $companyName;
        $this->slug        = $slug;
        $this->type        = $type;

    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $contactEmail = $this->type === 'service' ? config('global.LISTING-CLAIM-PROFILE') : 'listing@goodfirms.com';
        return $this->subject("Your profile claim request at Goodfirms has been received")->view('emails.user.claim-request-submitted')
            ->with('firstName', $this->firstName)
            ->with('companyLogo', $this->companyLogo)
            ->with('companyName', $this->companyName)
            ->with('slug', $this->slug)
            ->with('type', $this->type)
            ->with('contactEmail', $contactEmail);
    }
}

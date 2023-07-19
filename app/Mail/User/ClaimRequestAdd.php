<?php

namespace App\Mail\User;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ClaimRequestAdd extends Mailable
{
    use Queueable, SerializesModels;

    protected $firstName;
    protected $lastname;
    protected $companyName;
    protected $type;
    protected $slug;
    protected $email;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($firstName,$lastname,$companyName,$type,$slug,$email)
    {
        $this->firstName   = $firstName;
        $this->lastname    = $lastname;
        $this->companyName = $companyName;
        $this->slug        = $slug;
        $this->type        = $type;
        $this->email        = $email;

    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject(ucfirst($this->type)." Profile Claim Request - ".$this->companyName)->view('emails.user.claim-request-add')
            ->with('firstName', $this->firstName)
            ->with('lastname', $this->lastname)
            ->with('companyName', $this->companyName)
            ->with('slug', $this->slug)
            ->with('type', $this->type)
            ->with('email', $this->email);
    }
}

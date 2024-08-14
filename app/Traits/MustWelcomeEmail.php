<?php

namespace App\Traits;

use App\Notifications\WelcomeEmail;

trait MustWelcomeEmail
{
    /**
     * Determine if the user has verified their email address.
     *
     * @return bool
     */
    public function hasWelcomedEmail(): bool
    {
        return ! config('global.send_mail');
    }

    /**
     * Send the email verification notification.
     *
     * @return void
     */
    public function sendWelcomeNotification(): void
    {
        $this->notify(new WelcomeEmail( $this->name, $this->profile_pic ));
    }
}

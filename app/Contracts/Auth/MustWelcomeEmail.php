<?php

namespace App\Contracts\Auth;

interface MustWelcomeEmail
{
    /**
     * Determine if the user has verified their email address.
     *
     * @return bool
     */
    public function hasWelcomedEmail(): bool;

    /**
     * Send the email verification notification.
     *
     * @return void
     */
    public function sendWelcomeNotification(): void;
}

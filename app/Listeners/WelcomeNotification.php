<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Registered;
use App\Contracts\Auth\MustWelcomeEmail;

class WelcomeNotification
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param Registered $event
     * @return void
     */
    public function handle(Registered $event): void
    {
        if ($event->user instanceof MustWelcomeEmail && ! $event->user->hasWelcomedEmail()) {
            $event->user->sendWelcomeNotification();
        }
    }
}

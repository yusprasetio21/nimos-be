<?php

namespace App\Domains\Auth\Listeners;

use App\Domains\Auth\Events\AdminGeneratedUser;
use App\Domains\Auth\Notifications\VerifyEmailWithPassword;

class SendPasswordGeneratedEmail
{
    /**
     * Handle the event.
     *
     * @param  \App\Domains\Auth\Events\AdminGeneratedUser  $event
     * @return void
     */
    public function handle(AdminGeneratedUser $event)
    {
        $event->user->notify(new VerifyEmailWithPassword($event->password));
    }
}

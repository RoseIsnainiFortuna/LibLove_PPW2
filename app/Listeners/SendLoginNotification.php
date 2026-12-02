<?php

namespace App\Listeners;

use App\Mail\LoginNotification;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Mail;

class SendLoginNotification
{
    public function handle(Login $event): void
    {
        Mail::to($event->user->email)
            ->send(new LoginNotification($event->user));
    }
}

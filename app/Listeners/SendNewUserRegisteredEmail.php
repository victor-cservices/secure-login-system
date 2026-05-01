<?php

namespace App\Listeners;

use App\Events\NewUserRegistered;
use App\Mail\WelcomeNewUserMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class SendNewUserRegisteredEmail implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 60;

    public function viaConnection(): string
    {
        return 'database';
    }

    public function viaQueue(): string
    {
        return 'emails';
    }

    /**
     * @return array<int, int>
     */
    public function backoff(): array
    {
        return [10, 60, 300];
    }

    public function handle(NewUserRegistered $event): void
    {
        Mail::to($event->user->email)->send(new WelcomeNewUserMail($event->user));
    }
}

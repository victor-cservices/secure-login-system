<?php

namespace App\Listeners;

use App\Events\NewUserRegistered;
use Illuminate\Support\Facades\Log;

class LogNewUserRegistration
{
    public function handle(NewUserRegistered $event): void
    {
        Log::info('New user registered.', [
            'user_id' => $event->user->id,
            'name' => $event->user->name,
            'email' => $event->user->email,
            'role' => $event->user->role,
        ]);
    }
}

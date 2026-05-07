<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;

class TouchLastLoginAt
{
    public function handle(Login $event): void
    {
        $event->user->forceFill(['last_login_at' => now()])->saveQuietly();
    }
}

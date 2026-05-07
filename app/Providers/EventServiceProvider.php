<?php

namespace App\Providers;

use App\Events\ProjectAssigned;
use App\Listeners\NotifyProjectManagerOfAssignment;
use Illuminate\Auth\Events\Login;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        ProjectAssigned::class => [
            NotifyProjectManagerOfAssignment::class,
        ],
        Login::class => [
            \App\Listeners\TouchLastLoginAt::class,
        ],
    ];

    public function boot(): void
    {
        //
    }

    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}

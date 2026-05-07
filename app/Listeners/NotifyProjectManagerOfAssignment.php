<?php

namespace App\Listeners;

use App\Events\ProjectAssigned;
use App\Notifications\ProjectAssignedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;

class NotifyProjectManagerOfAssignment implements ShouldQueue
{
    public function handle(ProjectAssigned $event): void
    {
        $event->projectManager->notify(new ProjectAssignedNotification($event->project));
    }
}

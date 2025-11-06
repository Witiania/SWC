<?php

namespace App\Listeners;

use App\Events\TaskCreated;
use App\Notifications\TaskCreatedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendTaskCreatedNotification implements ShouldQueue
{
    public function handle(TaskCreated $event): void
    {
        $task = $event->task->loadMissing(['assignee']);

        if ($task->assignee) {
            $task->assignee->notify(new TaskCreatedNotification($task));
        }
    }
}



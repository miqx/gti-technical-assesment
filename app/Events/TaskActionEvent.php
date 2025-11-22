<?php

namespace App\Events;

use App\Enum\TaskLogTypes;
use App\Models\Task;
use App\Models\User;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 *
 */
class TaskActionEvent
{
    use Dispatchable, SerializesModels;


    /**
     * @param User $user
     * @param TaskLogTypes $type
     * @param array|null $changes
     * @param Task|Model $task
     */
    public function __construct(
        public User $user, // who did the action
        public TaskLogTypes $type, // action type
        public array|null $changes = null, // changes made to the task
        public Task|Model $task, // task that was affected
    )
    {
        //
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('channel-name'),
        ];
    }
}

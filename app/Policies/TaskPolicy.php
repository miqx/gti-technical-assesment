<?php

namespace App\Policies;

use App\Enum\UserRoles;
use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function manage(User $user, Task $task)
    {
        if($user->role === UserRoles::ADMIN) return true;

        if($user->id === $task->assigned_to) return true;

        return false;
    }
}

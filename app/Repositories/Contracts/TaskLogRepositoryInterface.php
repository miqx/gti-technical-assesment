<?php

namespace App\Repositories\Contracts;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

interface TaskLogRepositoryInterface
{

    /**
     * @param User $user
     * @param Task|Model $task
     * @param array $data
     * @return Model
     */
    public function create(User $user, Task|Model $task, array $data) : Model;
}

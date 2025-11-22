<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Contracts\TaskLogRepositoryInterface;
use Illuminate\Database\Eloquent\Model;

class TaskLogRepository extends BaseEloquentRepository implements TaskLogRepositoryInterface
{
    /**
     * @param User $user
     * @param Task|Model $task
     * @param array $data
     * @return Model
     */
    public function create(User $user, Task|Model $task, array $data) : Model
    {
        $log = $this->model->fill($data);
        $log->user()->associate($user);
        $log->task()->associate($task);
        $log->save();

        return $log;
    }

}

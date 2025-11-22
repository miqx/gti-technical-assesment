<?php

namespace App\Repositories\Contracts;
use App\Exceptions\TaskUpdateException;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

interface TaskRepositoryInterface
{
    /**
     * @param array $relations
     * @return TaskRepositoryInterface
     */
    public function loadWithRelations(array $relations) : TaskRepositoryInterface;
    /**
     * @param array $relations
     * @return Task
     */
    public function findWithRelations(int $id, array $relations) : Model;
    /**
     * @param array $data
     * @param User|null $user
     * @return Model
     */
    public function create(array $data, ?User $user = null) : Model;

    /**
     * @param Task $task
     * @param array $updateData
     * @return Model
     * @throws TaskUpdateException
     */
    public function optimisticUpdate(Task $task, array $updateData) : Model;

    /**
     * @param array $filters
     * @return TaskRepositoryInterface
     */
    public function withFilters(array $filters = [], User|null $user = null) : TaskRepositoryInterface;

}

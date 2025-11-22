<?php

namespace App\Repositories;

use App\Enum\UserRoles;
use App\Exceptions\TaskUpdateException;
use App\Models\Task;
use App\Models\User;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Database\Eloquent\Model;


class TaskRepository extends BaseEloquentRepository implements TaskRepositoryInterface
{
    /**
     * @param array $relations
     * @return TaskRepositoryInterface
     */
    public function loadWithRelations(array $relations) : TaskRepositoryInterface
    {
        $this->model = $this->model->with($relations);
        return $this;
    }

    /**
     * @param array $relations
     * @return Model
     */
    public function findWithRelations(int $id, array $relations) : Model
    {
        return $this->loadWithRelations($relations)->find($id);
    }

    /**
     * @param array $data
     * @param User|null $user
     * @return Model
     */
    public function create(array $data, ?User $user = null) : Model
    {
        $task = $this->model->fill($data);

        // Attach user if there is one
        if(!empty($user))
        {
            $task->assignedTo()->associate($user);
        }
        // Save the task
        $task->save();

        // Attach tags if there are any
        if(!empty($data['tags']))
        {
            $task->tags()->sync($data['tags']);
        }

        return $task->load([
            'assignedTo',
            'tags'
        ]);
    }


    /**
     * @param Task $task
     * @param array $updateData
     * @return Model
     * @throws TaskUpdateException
     */
    public function optimisticUpdate(Task $task, array $updateData) : Model
    {
        if($task->version === $updateData['version'])
        {
            // Proceed with the update
            $updateData['version'] = $updateData['version'] + 1;
            $task->update($updateData);

            // Attach tags if there are any
            if(!empty($updateData['tags'])) {
                $task->tags()->sync($updateData['tags']);
            }
        }
        else
        {
            throw new TaskUpdateException('Task version mismatch.', 500);
        }

        return $task->refresh();
    }

    /**
     * @param array $filters
     * @return TaskRepositoryInterface
     */
    public function withFilters(array $filters = [], User|null $user = null) : TaskRepositoryInterface
    {
        // filter by status
        if(!empty($filters['status']))
        {
            $this->model = $this->model->where('status', $filters['status']);
        }

        // filter by priority
        if(!empty($filters['priority']))
        {
            $this->model = $this->model->where('priority', $filters['priority']);
        }

        // filter by assigned_to
        if($user->role === UserRoles::ADMIN)
        {
            if(!empty($filters['assigned_to']))
            {
                $this->model = $this->model->where('assigned_to', $filters['assigned_to']);
            }
        }
        else
        {
            // automatically filter by the logged-in user if not an admin.
            $this->model = $this->model->where('assigned_to', $user->id);
        }

        // filter by due_date
        if(!empty($filters['due_date_from']) && !empty($filters['due_date_to']))
        {
            $this->model = $this->model->whereBetween('due_date', [$filters['due_date_from'], $filters['due_date_to']]);
        }

        // filter by tags
        if(!empty($filters['tags']))
        {
            $this->model = $this->model->whereHas('tags', function($query) use ($filters) {
                $query->whereIn('tags.id', $filters['tags']);
            });
        }

        // filter by search term
        if(!empty($filters['search']))
        {
            $this->model = $this->model->whereFulltext(['title', 'description'], $filters['search']);
        }

        // sort by
        if(!empty($filters['sort_by']))
        {
            $this->model = $this->model->orderBy($filters['sort_by'], $filters['sort_order'] ?? 'desc');
        }

        return $this;
    }
}

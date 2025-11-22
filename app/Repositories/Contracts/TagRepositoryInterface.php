<?php

namespace App\Repositories\Contracts;
use App\Exceptions\TaskUpdateException;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

interface TagRepositoryInterface
{
    /**
     * @param array $data
     * @param User|null $user
     * @return Model
     */
    public function create(array $data, ?User $user = null) : Model;

    /**
     * @param array $data
     * @param int $id
     * @return Model
     */
    public function update(array $data, int $id) : Model;
}

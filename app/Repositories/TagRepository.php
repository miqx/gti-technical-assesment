<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Contracts\TagRepositoryInterface;
use Illuminate\Database\Eloquent\Model;


class TagRepository extends BaseEloquentRepository implements TagRepositoryInterface
{
    /**
     * @param array $data
     * @param User|null $user
     * @return Model
     */
    public function create(array $data, ?User $user = null) : Model
    {
        return $this->model->create($data);
    }

    /**
     * @param array $data
     * @param int $id
     * @return Model
     */
    public function update(array $data, int $id) : Model
    {
        $tag = $this->model->find($id);
        $tag->update($data);

        return $tag->refresh();
    }
}

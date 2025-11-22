<?php

namespace App\Repositories;

use App\Repositories\Contracts\BaseEloquentRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;


abstract class BaseEloquentRepository implements BaseEloquentRepositoryInterface
{

    /**
     * BaseRepository constructor.
     *
     * @param mixed $model
     */
    public function __construct(protected mixed $model)
    {

    }

    /**
     * @return mixed
     */
    public function getModel(): mixed
    {
        return $this->model;
    }

    /**
     * @param mixed $model
     * @return BaseEloquentRepositoryInterface
     */
    public function setModel(mixed $model): BaseEloquentRepositoryInterface
    {
        $this->model = $model;
        return $this;
    }

    /**
     * @return Collection
     *
     */
    public function all(): Collection
    {
        return $this->model->all();
    }

    /**
     * @param string $id
     * @param string|null $table
     * @return Model
     */
    public function find(string $id, string|null $table = null): Model
    {
        if(!empty($table))
        {
            return $this->model->where("{$table}.eid", $id)->firstOrFail();
        }
        return $this->model->find($id);
    }

    /**
     * find and allow it to be null
     * @param string $id
     * @return Model|null
     */
    public function findNullable(string $id): ?Model
    {
        return $this->model->where('eid', $id)->first();
    }

    /**
     * @param array $ids
     * @return Collection
     */
    public function findMany(array $ids): Collection
    {
        return $this->model->whereIn('eid', $ids)->get();
    }

    /**
     * @param Model $model
     * @return bool|null
     */
    public function destroy(Model $model): bool|null
    {
        return $model->delete();
    }

    /**
     * @return bool
     */
    public function delete(): bool
    {
        if (($this->model instanceof Collection)) {
            return $this->model->toQuery()->delete();
        }
        return $this->model->delete();
    }

    /**
     * @return Collection
     */
    public function get(): Collection
    {
        return $this->model->get();
    }

    /**
     * @return int
     */
    public function count(): int
    {
        return $this->model->count();
    }

    /**
     * @param int $pageSize
     * @return LengthAwarePaginator
     */
    public function paginate(int $pageSize = 10): LengthAwarePaginator
    {
        return $this->model->paginate($pageSize);
    }

    /**
     * @return Model|null
     */
    public function first(): Model|null
    {
        return $this->model->first();
    }

    /**
     * @return bool
     */
    public function exists(): bool
    {
        return $this->model->exists();
    }

    /**
     * @param $args
     * @return BaseEloquentRepositoryInterface
     */
    public function with($args): BaseEloquentRepositoryInterface
    {
        $this->model = $this->model->with($args);
        return $this;
    }

    /**
     * @return string
     */
    public function toQuery(): string
    {
        return $this->model->toSql();
    }

    /**
     * @param string $column
     * @param string $direction
     * @return BaseEloquentRepositoryInterface
     */
    public function orderBy(string $column, string $direction = 'ASC'): BaseEloquentRepositoryInterface
    {
        $this->model = $this->model->orderBy($column, $direction);
        return $this;
    }

    /**
     * This queries a case-insensitive whereIn function
     * @param string $column
     * @param array $values
     * @return BaseEloquentRepositoryInterface
     */
    public function whereInCI(string $column, array $values): BaseEloquentRepositoryInterface
    {
        $lowerArray = array_map('strtolower', $values);
        $placeholders = implode(',', array_fill(0, count($lowerArray), '?'));
        $this->model = $this->model->whereRaw("LOWER({$column}) IN ({$placeholders})", $lowerArray);
        return $this;
    }

    /**
     * @param array $select
     * @return BaseEloquentRepositoryInterface
     */
    public function select(array $fields) : BaseEloquentRepositoryInterface
    {
        $this->model = $this->model->select($fields);
        return $this;
    }

    /**
     * @param int $num
     * @param callable $function
     * @return BaseEloquentRepositoryInterface
     */
    public function chunk(int $num, callable $function) : BaseEloquentRepositoryInterface
    {
        $this->model = $this->model->chunk($num, $function);
        return $this;
    }

    /**
     * @param string $id
     * @return Model
     */
    public function findWithTrashed(string $id) : Model
    {
        return $this->model->withTrashed()->find($id);
    }
}

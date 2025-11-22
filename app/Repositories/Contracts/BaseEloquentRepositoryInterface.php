<?php

namespace App\Repositories\Contracts;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder;

interface BaseEloquentRepositoryInterface
{

    /**
     * @param Model|Builder|EloquentBuilder $model
     */
    public function __construct(Model|Builder|EloquentBuilder $model);

    /**
     * @param string $id
     * @param string|null $table
     * @return Model
     */
    public function find(string $id, string|null $table = null): Model;

    /**
     * @return mixed
     */
    public function getModel(): mixed;

    /**
     * @param mixed $model
     * @return self
     */
    public function setModel(mixed $model): self;

    /**
     * @param string $id
     * @return Model|null
     */
    public function findNullable(string $id): Model|null;

    /**
     * @param array $ids
     * @return Collection
     */
    public function findMany(array $ids): Collection;

    /**
     * @param Model $model
     * @return bool|null
     */
    public function destroy(Model $model): bool|null;

    /**
     * @return bool
     */
    public function delete(): bool;

    /**
     * @return Collection
     */
    public function get(): Collection;

    /**
     * @return int
     */
    public function count(): int;

    /**
     * @param int $pageSize
     * @return LengthAwarePaginator
     */
    public function paginate(int $pageSize = 10): LengthAwarePaginator;

    /**
     * @return Model|null
     */
    public function first(): Model|null;


    /**
     * @param $args
     * @return BaseEloquentRepositoryInterface
     */
    public function with($args): BaseEloquentRepositoryInterface;

    /**
     * @return bool
     */
    public function exists(): bool;

    /**
     * @return string
     */
    public function toQuery(): string;

    /**
     * @param string $column
     * @param string $direction
     * @return BaseEloquentRepositoryInterface
     */
    public function orderBy(string $column, string $direction = 'ASC'): BaseEloquentRepositoryInterface;

    /**
     * @param array $fields
     * @return BaseEloquentRepositoryInterface
     */
    public function select(array $fields) : BaseEloquentRepositoryInterface;

    /**
     * @param int $num
     * @param callable $function
     * @return BaseEloquentRepositoryInterface
     */
    public function chunk(int $num, callable $function) : BaseEloquentRepositoryInterface;

    /**
     * @param string $column
     * @param array $values
     * @return BaseEloquentRepositoryInterface
     */
    public function whereInCI(string $column, array $values): BaseEloquentRepositoryInterface;

    /**
     * @param string $id
     * @return Model
     */
    public function findWithTrashed(string $id) : Model;
}

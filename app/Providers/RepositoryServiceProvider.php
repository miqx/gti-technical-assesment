<?php

namespace App\Providers;

use App\Models\Tag;
use App\Models\Task;
use App\Models\TaskLog;
use App\Models\User;
use App\Repositories\BaseEloquentRepository;
use App\Repositories\Contracts\BaseEloquentRepositoryInterface;
use App\Repositories\Contracts\TagRepositoryInterface;
use App\Repositories\Contracts\TaskLogRepositoryInterface;
use App\Repositories\Contracts\TaskRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\TagRepository;
use App\Repositories\TaskLogRepository;
use App\Repositories\TaskRepository;
use App\Repositories\UserRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {

        $this->app->bind(BaseEloquentRepositoryInterface::class, BaseEloquentRepository::class);

        $this->app->bind(TaskRepositoryInterface::class, function () {
            return new TaskRepository(new Task());
        });

        $this->app->bind(UserRepositoryInterface::class, function () {
            return new UserRepository(new User());
        });

        $this->app->bind(TagRepositoryInterface::class, function () {
            return new TagRepository(new Tag());
        });

        $this->app->bind(TaskLogRepositoryInterface::class, function () {
            return new TaskLogRepository(new TaskLog());
        });

    }
}

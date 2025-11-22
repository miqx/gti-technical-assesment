<?php

namespace App\Providers;

use App\Models\Tag;
use App\Models\Task;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to your application's "home" route.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/home';

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     */
    public function boot(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });


        $this->bind('user', function (int $id) {
            return User::where('id', $id)->firstOrFail();
        });

        $this->bind('task', function (int $id) {
            if(Route::currentRouteName() === 'tasks.restore')
            {
                return Task::withTrashed()->where('id', $id)->firstOrFail();
            }
            return Task::where('id', $id)->firstOrFail();
        });

        $this->bind('tag', function (int $id) {
            return Tag::where('id', $id)->firstOrFail();
        });
    }
}

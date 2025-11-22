<?php

use App\Http\Controllers\TagController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/


/**
 * @group Auth Routes unguarded routes
 */
Route::group(['prefix' => 'auth'], function () {
    Route::post('/login', [AuthController::class, 'login']);
});



/**
 *
 *  Used Laravel Sanctum for authentication
 * @group Auth Routes
 * */
Route::group(['middleware' => ['auth:sanctum']], function () {

    /**
     * @group User Routes
     */
    Route::group(['prefix' => 'user',], function () {
        Route::get('/', [AuthController::class, 'user']);
    });

    /**
     * @group Task Routes
     * */
    Route::group(['prefix' => 'tasks',], function () {
        Route::get('', [TaskController::class, 'index']);
        Route::get('/{task}', [TaskController::class, 'show']);
        Route::post('', [TaskController::class, 'store']);
        Route::put('/{task}', [TaskController::class, 'update']);
        Route::patch('/{task}/toggle-status', [TaskController::class, 'updateStatus']);
        Route::patch('/{task}/restore', [TaskController::class, 'restore'])->name('tasks.restore');
        Route::delete('/{task}', [TaskController::class, 'destroy']);
    });

    /**
     * @group Tag Routes
     * */
    Route::group(['prefix' => 'tags',], function () {
        Route::get('/', [TagController::class, 'index']);
        Route::post('/', [TagController::class, 'store']);
        Route::put('/{tag}', [TagController::class, 'update']);
        Route::delete('/{tag}', [TagController::class, 'delete']);
    });

});


<?php

namespace Tests\Feature\Tasks;

use App\Enum\TaskPriority;
use App\Enum\TaskStatuses;
use App\Models\Tag;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class TaskDeleteTest extends TestCase
{
    use RefreshDatabase;


    public static function tasksData(): array
    {
        return [
            'tasks' => [
                function () : array
                {
                    return [
                        'tasks' => Task::factory()->create(),
                        'users' => User::factory()->isAdmin()->create(),
                    ];
                }
            ],
        ];
    }

    #[DataProvider('tasksData')]
    public function test_delete_without_errors(callable $taskData): void
    {
        // Arrange
        $dataProvider = $taskData();
        $user = $dataProvider['users'];
        $task = $dataProvider['tasks'];
        Sanctum::actingAs($user);

        // Act
        $response = $this->deleteJson("/api/tasks/{$task->id}");
        DB::commit();

        // Assert
        $response->assertStatus(200);
        $this->assertSoftDeleted($task);

    }

    #[DataProvider('tasksData')]
    public function test_delete_with_errors(callable $taskData): void
    {
        // Arrange
        $dataProvider = $taskData();
        $user = $dataProvider['users'];
        Sanctum::actingAs($user);

        // Act
        $response = $this->deleteJson("/api/tasks/1211"); // Assuming 1211 is an invalid task ID

        // Assert
        $response->assertStatus(404);
    }

}

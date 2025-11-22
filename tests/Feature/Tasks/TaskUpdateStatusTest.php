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

class TaskUpdateStatusTest extends TestCase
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
    public function test_update_status_without_errors(callable $taskData): void
    {
        // Arrange
        $dataProvider = $taskData();
        $user = $dataProvider['users'];
        $task = $dataProvider['tasks'];
        Sanctum::actingAs($user);

        $updateData = [
            'status' => TaskStatuses::COMPLETED->value,
            'version' => $task->version
        ];

        // Act
        $response = $this->patchJson("/api/tasks/{$task->id}/toggle-status", $updateData);
        $task->refresh();

        // Assert
        $response->assertStatus(200);
        $this->assertDatabaseHas('tasks', $task->toArray());
    }

    #[DataProvider('tasksData')]
    public function test_update_status_with_errors(callable $taskData): void
    {
        // Arrange
        $dataProvider = $taskData();
        $user = $dataProvider['users'];
        $task = $dataProvider['tasks'];
        Sanctum::actingAs($user);

        $data = [
            'status' => 'asd',
            'version' => 'asd'
        ];

        // Act
        $response = $this->patchJson("/api/tasks/{$task->id}/toggle-status", $data);

        // Assert
        $response->assertStatus(422)
        ->assertJsonValidationErrors(['status', 'version']);

    }

}

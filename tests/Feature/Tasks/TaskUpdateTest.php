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

class TaskUpdateTest extends TestCase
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
    public function test_update_without_errors(callable $taskData): void
    {
        // Arrange
        $dataProvider = $taskData();
        $user = $dataProvider['users'];
        $task = $dataProvider['tasks'];
        Sanctum::actingAs($user);

        $updateData = [
            'title' => 'Task in result',
            'description' => 'Task description',
            'due_date' => now()->addDays(10)->format('Y-m-d'),
            'priority' => TaskPriority::HIGH->value,
            'assigned_to' => $user->id,
            'version' => 1
        ];

        // Act
        $response = $this->putJson("/api/tasks/{$task->id}", $updateData);
        $updateData['version'] = $updateData['version'] + 1;

        // Assert
        $response->assertStatus(200);
        $this->assertDatabaseHas('tasks', $updateData);
    }

    #[DataProvider('tasksData')]
    public function test_update_with_errors(callable $taskData): void
    {
        // Arrange
        $dataProvider = $taskData();
        $user = $dataProvider['users'];
        $task = $dataProvider['tasks'];
        Sanctum::actingAs($user);

        $data = [
            'title' => null,
            'description' => true,
            'due_date' => 'aaaaa',
            'priority' => '123',
            'assigned_to' => 'asd',
            'version' => 7
        ];

        // Act
        $response = $this->putJson("/api/tasks/{$task->id}", $data);

        // Assert
        $response->assertStatus(422)
        ->assertJsonValidationErrors(['title', 'description', 'due_date', 'priority', 'assigned_to', 'version']);

    }

}

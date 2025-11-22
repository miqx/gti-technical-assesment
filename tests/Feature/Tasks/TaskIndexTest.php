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

class TaskIndexTest extends TestCase
{
    use RefreshDatabase;
    public static function tasksData(): array
    {
        return [
            'tasks' => [
                function () : array
                {
                    return [
                        'tasks' => Task::factory(10)->create(),
                        'users' => User::factory()->isAdmin()->create(),
                    ];
                }
            ],
        ];
    }

    #[DataProvider('tasksData')]
    public function test_index_without_filters(callable $taskData ): void
    {
        // Arrange
        $dataProvider = $taskData();
        Sanctum::actingAs($dataProvider['users']);
        $tasks = $dataProvider['tasks'];

        // Act
        $response = $this->get('/api/tasks');

        // Assert
        $response->assertStatus(200);
        $response->assertJsonCount($tasks->count(), 'data');
        $response->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'title',
                    'description',
                    'status'
                ]
            ]
        ]);
    }

    #[DataProvider('tasksData')]
    public function test_index_with_filters(callable $taskData ): void
    {
        // Arrange
        $dataProvider = $taskData();
        Sanctum::actingAs($dataProvider['users']);
        $task = Task::factory()
            ->hasAttached(Tag::factory()->create([
                'name' => 'taskTag'
            ]))
            ->create([
                'title' => 'Task in result',
                'assigned_to' => $dataProvider['users']->id,
                'status' => TaskStatuses::IN_PROGRESS->value,
                'due_date' => now()->addDays(10),
                'priority' => TaskPriority::HIGH->value
            ]);

        // Commit the transaction started by RefreshDatabase
        DB::commit();

        // Act
        $response = $this->json(
            method:'GET',
            uri: '/api/tasks',
            data: [
                'assigned_to' => $dataProvider['users']->id,
                'search' => 'Task',
                'sort_by' => 'title',
                'sort_order' => 'desc',
                'tags' => [1], // assuming only one tag exists
                'status' => TaskStatuses::IN_PROGRESS->value,
                'due_date_from' => now()->addDays(5)->toDateString(),
                'due_date_to' => now()->addDays(15)->toDateString(),
                'priority' => TaskPriority::HIGH->value
            ]
        );

        // Assert
        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
        $response->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'title',
                    'description',
                    'status'
                ]
            ]
        ]);
    }
}

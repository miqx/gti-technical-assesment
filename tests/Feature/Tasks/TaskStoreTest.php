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

class TaskStoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_without_errors(): void
    {
        // Arrange
        $user = User::factory()->isAdmin()->create();
        Sanctum::actingAs($user);

        $data = [
            'title' => 'Task in result',
            'description' => 'Task description',
            'status' => TaskStatuses::IN_PROGRESS->value,
            'due_date' => now()->addDays(10)->format('Y-m-d'),
            'priority' => TaskPriority::HIGH->value,
            'assigned_to' => $user->id,
        ];

        // Act
        $response = $this->post('/api/tasks', $data);

        // Assert
        $response->assertStatus(201);
        $this->assertDatabaseHas('tasks', $data);
    }

    public function test_store_with_errors(): void
    {
        // Arrange
        $user = User::factory()->isAdmin()->create();
        Sanctum::actingAs($user);

        $data = [
            'title' => null,
            'description' => true,
            'status' => 'asd',
            'due_date' => 'aaaaa',
            'priority' => '123',
            'assigned_to' => 'asd',
        ];

        // Act
        $response = $this->postJson('/api/tasks', $data);

        // Assert
        $response->assertStatus(422)
        ->assertJsonValidationErrors(['title', 'description', 'status', 'due_date', 'priority', 'assigned_to']);

    }

}

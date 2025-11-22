<?php

namespace Tests\Feature\Tags;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;
use App\Models\Tag;

class TagStoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_task_without_errors(): void
    {
        // Arrange
        $user = User::factory()->isAdmin()->create();
        Sanctum::actingAs($user);
        $data = [
            'name' => 'test tag',
            'color' => '#0000'
        ];

        // Act
        $response = $this->postJson('/api/tags', $data);

        // Assert
        $response->assertStatus(201);
        $this->assertDatabaseHas('tags', $data);
    }

    public function test_create_task_with_errors(): void
    {
        // Arrange
        $user = User::factory()->isAdmin()->create();
        Tag::factory()->create(['name' => 'test tag']);
        Sanctum::actingAs($user);
        $data = [
            'name' => 'test tag',
            'color' => 'red'
        ];

        // Act
        $response = $this->postJson('/api/tags', $data);

        // Assert
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'color']);
    }
}

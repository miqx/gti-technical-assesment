<?php

namespace Tests\Feature\Tags;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;
use App\Models\Tag;

class TagUpdateTest extends TestCase
{
    use RefreshDatabase;

    public static function tagsData(): array
    {
        return [
            'tags' => [
                function () : array
                {
                    return [
                        'tags' => Tag::factory()->create(),
                        'users' => User::factory()->isAdmin()->create(),
                    ];
                }
            ],
        ];
    }

    #[DataProvider('tagsData')]
    public function test_update_task_without_errors(callable $tagsData): void
    {
        // Arrange
        $tagsData = $tagsData();
        $user = $tagsData['users'];
        $tag = $tagsData['tags'];
        Sanctum::actingAs($user);

        $data = [
            'name' => 'test tag',
            'color' => '#0000'
        ];

        // Act
        $response = $this->putJson("/api/tags/{$tag->id}", $data);

        // Assert
        $response->assertStatus(200);
        $this->assertDatabaseHas('tags', $data);
    }

    #[DataProvider('tagsData')]
    public function test_update_task_with_errors(callable $tagsData): void
    {
        // Arrange
        $tagsData = $tagsData();
        $user = $tagsData['users'];
        $tag = $tagsData['tags'];
        Sanctum::actingAs($user);
        $data = [
            'name' => null,
            'color' => 'red'
        ];

        // Act
        $response = $this->putJson("/api/tags/{$tag->id}", $data);

        // Assert
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'color']);
    }
}

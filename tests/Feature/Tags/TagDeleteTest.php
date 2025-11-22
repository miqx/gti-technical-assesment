<?php

namespace Tests\Feature\Tags;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;
use App\Models\Tag;

class TagDeleteTest extends TestCase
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
    public function test_delete_task_without_errors(callable $tagsData): void
    {
        // Arrange
        $tagsData = $tagsData();
        $user = $tagsData['users'];
        $tag = $tagsData['tags'];
        Sanctum::actingAs($user);

        // Act
        $response = $this->deleteJson("/api/tags/{$tag->id}");

        // Assert
        $response->assertStatus(200);
        $this->assertSoftDeleted($tag);
    }

    #[DataProvider('tagsData')]
    public function test_delete_task_with_errors(callable $tagsData): void
    {
        // Arrange
        $tagsData = $tagsData();
        $user = $tagsData['users'];
        Sanctum::actingAs($user);

        // Act
        $response = $this->deleteJson("/api/tags/1211"); // Assuming 1211 is an invalid task ID

        // Assert
        $response->assertStatus(404);
    }
}

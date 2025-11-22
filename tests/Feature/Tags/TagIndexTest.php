<?php

namespace Tests\Feature\Tags;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;
use App\Models\Tag;

class TagIndexTest extends TestCase
{
    use RefreshDatabase;


    public static function tagsData(): array
    {
        return [
            'tags' => [
                function () : array
                {
                    return [
                        'tags' => Tag::factory(10)->create(),
                        'users' => User::factory()->isAdmin()->create(),
                    ];
                }
            ],
        ];
    }

    #[DataProvider('tagsData')]
    public function test_index_returns_tags(callable $tagsData): void
    {
        // Arrange
        $dataProvider = $tagsData();
        $user = $dataProvider['users'];
        $tags = $dataProvider['tags'];
        Sanctum::actingAs($user);

        // Act
        $response = $this->getJson('/api/tags');

        // Assert
        $response->assertStatus(200)
        ->assertJsonCount($tags->count(), 'data');

    }
}

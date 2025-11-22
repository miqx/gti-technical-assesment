<?php

namespace Database\Factories;

use App\Enum\TaskPriority;
use App\Enum\TaskStatuses;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'due_date' => fake()->dateTimeBetween('+1 week', '+1 month'),
            'status' => fake()->randomElement(TaskStatuses::values()),
            'priority' => fake()->randomElement(TaskPriority::values()),
            'assigned_to' => User::factory()->isUser()->create()->id,
            'metadata' => fake()->randomElement(['{"key": "value"}']),
            'version' => fake()->numberBetween(1, 10)
        ];
    }

    public function withTags() : static
    {
        $tags = Tag::factory()->count(3)->create();
        return $this->afterCreating(function ($task) use ($tags) {
            $task->tags()->attach($tags);
        });
    }
}

<?php

namespace Database\Factories;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<Task>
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
            'user_id' => User::factory(),
            'title' => fake()->sentence(4),
            'description' => fake()->optional()->paragraph(),
            'status' => fake()->randomElement(array_keys(Task::STATUSES)),
            'priority' => fake()->randomElement(array_keys(Task::PRIORITIES)),
            'due_date' => fake()->optional()->date(),
        ];
    }

    public function completed(?string $completedAt = null): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'done',
            'completed_at' => $completedAt ? Carbon::parse($completedAt) : now(),
        ]);
    }
}

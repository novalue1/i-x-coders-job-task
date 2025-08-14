<?php

namespace Database\Factories;

use App\Models\Task;
use App\Models\User;
use App\Enums\TaskStatusEnum;
use App\Enums\TaskPriorityEnum;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    protected $model = Task::class;

    public function definition(): array
    {
        $status = $this->faker->randomElement(TaskStatusEnum::values());
        $priority = $this->faker->randomElement(TaskPriorityEnum::values());
        
        return [
            'title' => $this->faker->sentence(6),
            'description' => $this->faker->paragraph(),
            'status' => $status,
            'priority' => $priority,
            'user_id' => User::factory(),
            'created_at' => $this->faker->dateTimeBetween('-2 months', 'now'),
            'updated_at' => now(),
        ];
    }

    public function pending(): self
    {
        return $this->state(fn () => ['status' => TaskStatusEnum::PENDING->value]);
    }

    public function inProgress(): self
    {
        return $this->state(fn () => ['status' => TaskStatusEnum::IN_PROGRESS->value]);
    }

    public function completed(): self
    {
        return $this->state(fn () => ['status' => TaskStatusEnum::COMPLETED->value]);
    }

    public function highPriority(): self
    {
        return $this->state(fn () => ['priority' => TaskPriorityEnum::HIGH->value]);
    }

    public function mediumPriority(): self
    {
        return $this->state(fn () => ['priority' => TaskPriorityEnum::MEDIUM->value]);
    }

    public function lowPriority(): self
    {
        return $this->state(fn () => ['priority' => TaskPriorityEnum::LOW->value]);
    }

    public function forUser(User $user): self
    {
        return $this->state(fn () => ['user_id' => $user->id]);
    }

    public function withCustomTitle(string $title): self
    {
        return $this->state(fn () => ['title' => $title]);
    }

    public function withCustomDescription(string $description): self
    {
        return $this->state(fn () => ['description' => $description]);
    }

    public function recentlyCreated(): self
    {
        return $this->state(fn () => [
            'created_at' => $this->faker->dateTimeBetween('-1 week', 'now'),
            'updated_at' => $this->faker->dateTimeBetween('-1 week', 'now'),
        ]);
    }

    public function oldTask(): self
    {
        return $this->state(fn () => [
            'created_at' => $this->faker->dateTimeBetween('-6 months', '-1 month'),
            'updated_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
        ]);
    }

    public function urgent(): self
    {
        return $this->state(fn () => [
            'priority' => TaskPriorityEnum::HIGH->value,
            'status' => TaskStatusEnum::IN_PROGRESS->value,
        ]);
    }

    public function simple(): self
    {
        return $this->state(fn () => [
            'priority' => TaskPriorityEnum::LOW->value,
            'status' => TaskStatusEnum::PENDING->value,
        ]);
    }

    public function complex(): self
    {
        return $this->state(fn () => [
            'priority' => TaskPriorityEnum::HIGH->value,
            'status' => TaskStatusEnum::IN_PROGRESS->value,
        ]);
    }

    public function overdue(): self
    {
        return $this->state(fn () => [
            'created_at' => $this->faker->dateTimeBetween('-3 months', '-1 month'),
            'updated_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'priority' => TaskPriorityEnum::HIGH->value,
            'status' => TaskStatusEnum::PENDING->value,
        ]);
    }

    public function recentlyCompleted(): self
    {
        return $this->state(fn () => [
            'status' => TaskStatusEnum::COMPLETED->value,
            'created_at' => $this->faker->dateTimeBetween('-2 weeks', '-1 day'),
            'updated_at' => $this->faker->dateTimeBetween('-1 day', 'now'),
        ]);
    }
}



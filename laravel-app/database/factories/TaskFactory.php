<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    protected $model = Task::class;

    public function definition(): array
    {
        return [
            'project_id' => Project::factory(),
            'title' => $this->faker->sentence(4),
            'description' => $this->faker->optional()->paragraph(),
            'status' => $this->faker->randomElement(Task::statuses()),
            'due_date' => $this->faker->optional()->dateTimeBetween('now', '+1 month'),
            'assignee_id' => User::factory(),
        ];
    }

    public function withoutAssignee(): self
    {
        return $this->state(fn () => ['assignee_id' => null]);
    }
}



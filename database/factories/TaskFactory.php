<?php

namespace Database\Factories;

use App\Models\Task;
use App\Models\User;
use App\Models\Status;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    protected $model = Task::class;

    public function definition()
    {
        return [
            'title' => $this->faker->words(4, true),
            'description' => $this->faker->paragraph(),
            'status_id'   => 1, // To Do default
            'creator_id'  => User::factory(),
            'assignee_id' => User::factory(),
            'report'      => null,
        ];
    }
}

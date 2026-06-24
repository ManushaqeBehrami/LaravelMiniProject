<?php

namespace Database\Factories\IssueTracker;

use App\Models\IssueTracker\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    protected $model = Project::class;

    public function definition(): array
    {
        $start = fake()->dateTimeBetween('-30 days', '+10 days');

        return [
            'owner_id' => User::factory(),
            'name' => fake()->bs(),
            'description' => fake()->paragraph(),
            'start_date' => $start,
            'deadline' => fake()->dateTimeBetween($start, '+60 days'),
        ];
    }
}

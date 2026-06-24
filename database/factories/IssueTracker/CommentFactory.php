<?php

namespace Database\Factories\IssueTracker;

use App\Models\IssueTracker\Comment;
use App\Models\IssueTracker\Issue;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Comment>
 */
class CommentFactory extends Factory
{
    protected $model = Comment::class;

    public function definition(): array
    {
        return [
            'issue_id' => Issue::factory(),
            'author_name' => fake()->name(),
            'body' => fake()->paragraph(),
        ];
    }
}

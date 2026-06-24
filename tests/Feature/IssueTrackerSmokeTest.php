<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IssueTrackerSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_open_the_projects_page(): void
    {
        $this->seed();

        $user = User::where('email', 'alice@example.com')->firstOrFail();

        $response = $this->actingAs($user)->get(route('issue-tracker.projects.index'));

        $response->assertOk();
        $response->assertSee('Projects');
    }

    public function test_guest_is_redirected_to_login_from_root(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('login'));
    }
}

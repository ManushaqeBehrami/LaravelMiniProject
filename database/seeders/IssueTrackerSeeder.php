<?php

namespace Database\Seeders;

use App\Models\IssueTracker\Comment;
use App\Models\IssueTracker\Issue;
use App\Models\IssueTracker\Project;
use App\Models\IssueTracker\Tag;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class IssueTrackerSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            DB::statement('PRAGMA foreign_keys = OFF');

            DB::table('issue_tag')->truncate();
            DB::table('issue_tracker_comments')->truncate();
            DB::table('issue_tracker_issues')->truncate();
            DB::table('issue_tracker_projects')->truncate();
            DB::table('issue_tracker_tags')->truncate();

            User::whereIn('email', [
                'alice@example.com',
                'bob@example.com',
                'carol@example.com',
            ])->delete();

            DB::statement('PRAGMA foreign_keys = ON');

            $alice = User::create([
                'name' => 'Alice Morgan',
                'email' => 'alice@example.com',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]);

            $bob = User::create([
                'name' => 'Bob Chen',
                'email' => 'bob@example.com',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]);

            $carol = User::create([
                'name' => 'Carol Singh',
                'email' => 'carol@example.com',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]);

            $tags = collect([
                ['name' => 'frontend', 'color' => '#38bdf8'],
                ['name' => 'backend', 'color' => '#6366f1'],
                ['name' => 'api', 'color' => '#14b8a6'],
                ['name' => 'auth', 'color' => '#a855f7'],
                ['name' => 'billing', 'color' => '#f59e0b'],
                ['name' => 'bug', 'color' => '#ef4444'],
                ['name' => 'qa', 'color' => '#10b981'],
                ['name' => 'deployment', 'color' => '#0f172a'],
                ['name' => 'integration', 'color' => '#ec4899'],
                ['name' => 'performance', 'color' => '#22c55e'],
                ['name' => 'security', 'color' => '#dc2626'],
                ['name' => 'documentation', 'color' => '#64748b'],
            ])->map(fn (array $tag) => Tag::create($tag));

            $projects = [
                Project::create([
                    'owner_id' => $alice->id,
                    'name' => 'Customer Portal Refresh',
                    'description' => 'Modernize the customer dashboard, tighten auth, and reduce support tickets.',
                    'start_date' => Carbon::parse('2026-06-03'),
                    'deadline' => Carbon::parse('2026-08-14'),
                ]),
                Project::create([
                    'owner_id' => $bob->id,
                    'name' => 'Billing Platform Integration',
                    'description' => 'Connect the app to the new invoice provider and reconcile payment webhooks.',
                    'start_date' => Carbon::parse('2026-06-10'),
                    'deadline' => Carbon::parse('2026-09-01'),
                ]),
                Project::create([
                    'owner_id' => $carol->id,
                    'name' => 'Release Engineering Hardening',
                    'description' => 'Stabilize deployment pipelines, add smoke checks, and improve rollback safety.',
                    'start_date' => Carbon::parse('2026-05-26'),
                    'deadline' => Carbon::parse('2026-07-22'),
                ]),
            ];

            $issues = [
                [
                    'project' => $projects[0],
                    'title' => 'Fix OAuth callback failures for Google sign-in',
                    'description' => 'Some users are redirected to a blank page after authentication when the callback URL has a trailing slash mismatch.',
                    'status' => 'in_progress',
                    'priority' => 'high',
                    'due_date' => Carbon::parse('2026-06-26'),
                    'tags' => ['auth', 'backend', 'bug', 'security'],
                    'comments' => [
                        ['author_name' => 'Alice Morgan', 'body' => 'Reproduced this on staging with a fresh Chrome profile.'],
                        ['author_name' => 'Bob Chen', 'body' => 'Likely related to the redirect URI config in the OAuth provider.'],
                    ],
                ],
                [
                    'project' => $projects[0],
                    'title' => 'Update dashboard cards with live activity counts',
                    'description' => 'Replace placeholder numbers with API-backed counts for projects, open issues, and overdue items.',
                    'status' => 'open',
                    'priority' => 'medium',
                    'due_date' => Carbon::parse('2026-07-03'),
                    'tags' => ['frontend', 'api', 'integration'],
                    'comments' => [
                        ['author_name' => 'Carol Singh', 'body' => 'Need a small endpoint that can be reused by the mobile app later.'],
                    ],
                ],
                [
                    'project' => $projects[0],
                    'title' => 'Add password reset email template',
                    'description' => 'The reset email still uses the default framework copy and needs branding plus clearer CTA copy.',
                    'status' => 'closed',
                    'priority' => 'low',
                    'due_date' => Carbon::parse('2026-06-12'),
                    'tags' => ['frontend', 'documentation'],
                    'comments' => [
                        ['author_name' => 'Alice Morgan', 'body' => 'Approved and shipped with the last sprint.'],
                    ],
                ],
                [
                    'project' => $projects[1],
                    'title' => 'Sync invoice status from payment webhook',
                    'description' => 'Paid and failed states from the provider should update local invoices without manual refresh.',
                    'status' => 'in_progress',
                    'priority' => 'high',
                    'due_date' => Carbon::parse('2026-06-30'),
                    'tags' => ['billing', 'backend', 'api', 'integration'],
                    'comments' => [
                        ['author_name' => 'Bob Chen', 'body' => 'Webhook signature verification is already in place.'],
                        ['author_name' => 'Alice Morgan', 'body' => 'Need to confirm the provider sends duplicate events and handle idempotency.'],
                    ],
                ],
                [
                    'project' => $projects[1],
                    'title' => 'Match tax totals with finance export',
                    'description' => 'Current rounding differences are causing small mismatches between the portal and the exported report.',
                    'status' => 'open',
                    'priority' => 'medium',
                    'due_date' => Carbon::parse('2026-07-08'),
                    'tags' => ['billing', 'qa', 'bug'],
                    'comments' => [
                        ['author_name' => 'Carol Singh', 'body' => 'QA found the mismatch only on invoices with multiple line items.'],
                    ],
                ],
                [
                    'project' => $projects[1],
                    'title' => 'Document invoice retry rules for support team',
                    'description' => 'Support needs a short guide that explains failed payments, retry windows, and manual reconciliation steps.',
                    'status' => 'closed',
                    'priority' => 'low',
                    'due_date' => Carbon::parse('2026-06-15'),
                    'tags' => ['documentation', 'billing'],
                    'comments' => [
                        ['author_name' => 'Alice Morgan', 'body' => 'Shared with support and finance.'],
                    ],
                ],
                [
                    'project' => $projects[2],
                    'title' => 'Fix deploy pipeline failing on asset build',
                    'description' => 'Production deploys fail when the frontend build step runs out of memory on the CI runner.',
                    'status' => 'in_progress',
                    'priority' => 'high',
                    'due_date' => Carbon::parse('2026-06-24'),
                    'tags' => ['deployment', 'frontend', 'performance', 'bug'],
                    'comments' => [
                        ['author_name' => 'Carol Singh', 'body' => 'Increasing the build memory limit should be enough for now.'],
                        ['author_name' => 'Bob Chen', 'body' => 'Also want to split the build into smaller chunks next sprint.'],
                    ],
                ],
                [
                    'project' => $projects[2],
                    'title' => 'Add staging smoke test after deploy',
                    'description' => 'We need a quick automated check for login and dashboard rendering before a deploy is marked successful.',
                    'status' => 'open',
                    'priority' => 'medium',
                    'due_date' => Carbon::parse('2026-07-05'),
                    'tags' => ['deployment', 'qa', 'integration'],
                    'comments' => [
                        ['author_name' => 'Alice Morgan', 'body' => 'A small smoke script is enough; no need for a heavy suite here.'],
                    ],
                ],
                [
                    'project' => $projects[2],
                    'title' => 'Rotate API secrets used by the queue worker',
                    'description' => 'The queue worker is still using an old provider token that should be rotated before the next release.',
                    'status' => 'closed',
                    'priority' => 'high',
                    'due_date' => Carbon::parse('2026-06-13'),
                    'tags' => ['security', 'backend', 'deployment'],
                    'comments' => [
                        ['author_name' => 'Bob Chen', 'body' => 'Secrets were moved to the env vault and the worker was redeployed.'],
                    ],
                ],
            ];

            foreach ($issues as $issueData) {
                $issue = Issue::create([
                    'project_id' => $issueData['project']->id,
                    'title' => $issueData['title'],
                    'description' => $issueData['description'],
                    'status' => $issueData['status'],
                    'priority' => $issueData['priority'],
                    'due_date' => $issueData['due_date'],
                ]);

                $issue->tags()->attach(
                    $tags->whereIn('name', $issueData['tags'])->pluck('id')->all()
                );

                foreach ($issueData['comments'] as $commentData) {
                    Comment::create([
                        'issue_id' => $issue->id,
                        'author_name' => $commentData['author_name'],
                        'body' => $commentData['body'],
                    ]);
                }
            }
        });
    }
}

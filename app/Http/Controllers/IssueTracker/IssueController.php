<?php

namespace App\Http\Controllers\IssueTracker;

use App\Http\Controllers\Controller;
use App\Http\Requests\IssueTracker\StoreIssueRequest;
use App\Http\Requests\IssueTracker\UpdateIssueRequest;
use App\Models\IssueTracker\Issue;
use App\Models\IssueTracker\Project;
use App\Models\IssueTracker\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class IssueController extends Controller
{
    public function index(Request $request): View
    {
        $issues = Issue::with(['project', 'tags'])
            ->withCount('comments')
            ->latest()
            ->get();

        $tags = Tag::orderBy('name')->get();

        return view('issue-tracker.issues.index', compact('issues', 'tags'));
    }

    public function create(): View
    {
        return view('issue-tracker.issues.create', [
            'projects' => Project::orderBy('name')->get(),
            'tags' => Tag::orderBy('name')->get(),
        ]);
    }

    public function store(StoreIssueRequest $request): RedirectResponse
    {
        $issue = DB::transaction(function () use ($request) {
            $issue = Issue::create($request->safe()->except('tags'));
            $issue->tags()->sync($request->input('tags', []));

            return $issue;
        });

        return redirect()
            ->route('issue-tracker.issues.show', $issue)
            ->with('success', 'Issue created.');
    }

    public function show(Issue $issue): View
    {
        $issue->load(['project', 'tags']);

        return view('issue-tracker.issues.show', [
            'issue' => $issue,
            'tags' => Tag::orderBy('name')->get(),
        ]);
    }

    public function edit(Issue $issue): View
    {
        return view('issue-tracker.issues.edit', [
            'issue' => $issue->load('tags'),
            'projects' => Project::orderBy('name')->get(),
            'tags' => Tag::orderBy('name')->get(),
        ]);
    }

    public function update(UpdateIssueRequest $request, Issue $issue): RedirectResponse
    {
        DB::transaction(function () use ($request, $issue) {
            $issue->update($request->safe()->except('tags'));
            $issue->tags()->sync($request->input('tags', []));
        });

        return redirect()
            ->route('issue-tracker.issues.show', $issue)
            ->with('success', 'Issue updated.');
    }

    public function destroy(Issue $issue): RedirectResponse
    {
        $issue->delete();

        return redirect()
            ->route('issue-tracker.issues.index')
            ->with('success', 'Issue deleted.');
    }
}

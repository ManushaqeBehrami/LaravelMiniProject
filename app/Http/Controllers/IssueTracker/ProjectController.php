<?php

namespace App\Http\Controllers\IssueTracker;

use App\Http\Controllers\Controller;
use App\Http\Requests\IssueTracker\StoreProjectRequest;
use App\Http\Requests\IssueTracker\UpdateProjectRequest;
use App\Models\IssueTracker\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        $projects = Project::withCount('issues')
            ->latest()
            ->paginate(10);

        return view('issue-tracker.projects.index', compact('projects'));
    }

    public function create(): View
    {
        return view('issue-tracker.projects.create');
    }

    public function store(StoreProjectRequest $request): RedirectResponse
    {
        $project = Project::create([
            'owner_id' => $request->user()->id,
            ...$request->validated(),
        ]);

        return redirect()
            ->route('issue-tracker.projects.show', $project)
            ->with('success', 'Project created.');
    }

    public function show(Project $project): View
    {
        $project->load([
            'owner',
            'issues' => fn ($query) => $query->with('tags')->withCount('comments')->latest(),
        ]);

        return view('issue-tracker.projects.show', compact('project'));
    }

    public function edit(Project $project): View
    {
        $this->authorize('update', $project);

        return view('issue-tracker.projects.edit', compact('project'));
    }

    public function update(UpdateProjectRequest $request, Project $project): RedirectResponse
    {
        $this->authorize('update', $project);

        $project->update($request->validated());

        return redirect()
            ->route('issue-tracker.projects.show', $project)
            ->with('success', 'Project updated.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $this->authorize('delete', $project);

        $project->delete();

        return redirect()
            ->route('issue-tracker.projects.index')
            ->with('success', 'Project deleted.');
    }
}

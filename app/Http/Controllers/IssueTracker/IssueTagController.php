<?php

namespace App\Http\Controllers\IssueTracker;

use App\Http\Controllers\Controller;
use App\Models\IssueTracker\Issue;
use App\Models\IssueTracker\Tag;
use Illuminate\Http\JsonResponse;

class IssueTagController extends Controller
{
    public function store(Issue $issue, Tag $tag): JsonResponse
    {
        $issue->tags()->syncWithoutDetaching([$tag->id]);

        return $this->response($issue);
    }

    public function destroy(Issue $issue, Tag $tag): JsonResponse
    {
        $issue->tags()->detach($tag->id);

        return $this->response($issue);
    }

    private function response(Issue $issue): JsonResponse
    {
        $issue->load('tags');

        $availableTags = Tag::orderBy('name')
            ->get()
            ->reject(fn (Tag $tag) => $issue->tags->contains('id', $tag->id))
            ->values();

        return response()->json([
            'attached_html' => view('issue-tracker.issues._attached-tags', compact('issue'))->render(),
            'available_html' => view('issue-tracker.issues._available-tags', compact('issue', 'availableTags'))->render(),
        ]);
    }
}

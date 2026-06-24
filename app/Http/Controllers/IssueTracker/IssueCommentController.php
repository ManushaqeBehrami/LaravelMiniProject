<?php

namespace App\Http\Controllers\IssueTracker;

use App\Http\Controllers\Controller;
use App\Http\Requests\IssueTracker\StoreCommentRequest;
use App\Models\IssueTracker\Comment;
use App\Models\IssueTracker\Issue;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IssueCommentController extends Controller
{
    public function index(Request $request, Issue $issue): JsonResponse
    {
        $comments = $issue->comments()
            ->latest()
            ->paginate(5);

        return response()->json([
            'html' => view('issue-tracker.comments._list', compact('comments'))->render(),
            'has_more' => $comments->hasMorePages(),
            'next_page' => $comments->currentPage() + 1,
        ]);
    }

    public function store(StoreCommentRequest $request, Issue $issue): JsonResponse
    {
        $comment = $issue->comments()->create($request->validated());

        return response()->json([
            'html' => view('issue-tracker.comments._item', ['comment' => $comment])->render(),
            'message' => 'Comment added.',
        ], 201);
    }
}

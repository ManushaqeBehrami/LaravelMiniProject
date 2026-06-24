<?php

namespace App\Http\Controllers\IssueTracker;

use App\Http\Controllers\Controller;
use App\Http\Requests\IssueTracker\StoreTagRequest;
use App\Models\IssueTracker\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TagController extends Controller
{
    public function index(): View
    {
        return view('issue-tracker.tags.index', [
            'tags' => Tag::orderBy('name')->paginate(12),
        ]);
    }

    public function store(StoreTagRequest $request): RedirectResponse
    {
        Tag::create($request->validated());

        return back()->with('success', 'Tag created.');
    }
}

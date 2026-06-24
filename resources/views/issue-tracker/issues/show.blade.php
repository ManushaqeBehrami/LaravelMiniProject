@extends('layouts.app')

@section('title', $issue->title)
@section('heading', $issue->title)

@section('content')
    <div class="grid gap-6 xl:grid-cols-[1.25fr_0.95fr]">
        <section class="surface rounded-lg p-6">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <p class="text-sm uppercase tracking-[0.25em] text-cyan-700">{{ $issue->project->name }}</p>
                    <p class="mt-3 text-slate-600">{{ $issue->description }}</p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('issue-tracker.issues.edit', $issue) }}" class="btn-secondary px-4 py-2">Edit</a>
                    <form action="{{ route('issue-tracker.issues.destroy', $issue) }}" method="POST" onsubmit="return confirm('Delete this issue?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn-danger px-4 py-2">Delete</button>
                    </form>
                </div>
            </div>

            <div class="mt-6 grid gap-3 md:grid-cols-3">
                <div class="rounded-md bg-cyan-50 p-4">
                    <p class="text-xs uppercase tracking-wider text-cyan-700">Status</p>
                    <p class="mt-2 text-slate-900">{{ $issue->statusLabel() }}</p>
                </div>
                <div class="rounded-md bg-amber-50 p-4">
                    <p class="text-xs uppercase tracking-wider text-amber-700">Priority</p>
                    <p class="mt-2 text-slate-900">{{ $issue->priorityLabel() }}</p>
                </div>
                <div class="rounded-md bg-fuchsia-50 p-4">
                    <p class="text-xs uppercase tracking-wider text-fuchsia-700">Due Date</p>
                    <p class="mt-2 text-slate-900">{{ $issue->due_date?->format('M d, Y') ?? 'Not set' }}</p>
                </div>
            </div>

            <div class="mt-6">
                <h2 class="text-lg font-semibold text-slate-900">Tags</h2>
                <div id="attached-tags" class="mt-3">
                    @include('issue-tracker.issues._attached-tags', ['issue' => $issue])
                </div>
            </div>
        </section>

        <section class="surface rounded-lg p-6" data-comments-url="{{ route('issue-tracker.issues.comments.index', $issue) }}">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-slate-900">Comments</h2>
                <span class="text-sm text-slate-500">Loaded via AJAX</span>
            </div>

            <form action="{{ route('issue-tracker.issues.comments.store', $issue) }}" method="POST" class="mt-5 space-y-4" data-comment-form>
                @csrf
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700" for="author_name">Author name</label>
                    <input id="author_name" name="author_name" class="w-full rounded-md border border-slate-200 bg-white px-4 py-3 text-slate-900">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700" for="body">Body</label>
                    <textarea id="body" name="body" rows="4" class="w-full rounded-md border border-slate-200 bg-white px-4 py-3 text-slate-900"></textarea>
                </div>
                <div data-comment-errors></div>
                <button class="btn-primary">Add Comment</button>
            </form>

            <div id="comments-list" class="mt-6 space-y-3"></div>

            <div class="mt-6">
                <h3 class="text-sm font-semibold uppercase tracking-[0.25em] text-slate-500">Attach Tags</h3>
                <div id="available-tags" class="mt-3 flex flex-wrap gap-2">
                    @include('issue-tracker.issues._available-tags', ['issue' => $issue, 'availableTags' => $tags->reject(fn ($tag) => $issue->tags->pluck('id')->contains($tag->id))])
                </div>
            </div>
        </section>
    </div>
@endsection

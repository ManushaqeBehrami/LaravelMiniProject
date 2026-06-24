@extends('layouts.app')

@section('title', 'Issues')
@section('heading', 'Issues')

@section('content')
    <div class="surface-soft overflow-hidden rounded-md p-5">
        <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
            <div class="grid gap-3 md:grid-cols-2 xl:grid-cols-4 xl:flex-1">
                <div>
                    <label class="mb-2 block text-xs uppercase tracking-wider text-cyan-700">Search</label>
                    <input data-issue-search placeholder="Title, description, tags..." class="w-full rounded-md border border-sky-200 bg-white px-4 py-3 text-slate-900">
                </div>
                <div>
                    <label class="mb-2 block text-xs uppercase tracking-wider text-amber-700">Status</label>
                    <select data-issue-status class="w-full rounded-md border border-amber-200 bg-white px-4 py-3 text-slate-900">
                        <option value="">All</option>
                        @foreach (['open', 'in_progress', 'closed'] as $status)
                            <option value="{{ $status }}">{{ __('issue-tracker.statuses.' . $status) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-2 block text-xs uppercase tracking-wider text-fuchsia-700">Priority</label>
                    <select data-issue-priority class="w-full rounded-md border border-fuchsia-200 bg-white px-4 py-3 text-slate-900">
                        <option value="">All</option>
                        @foreach (['low', 'medium', 'high'] as $priority)
                            <option value="{{ $priority }}">{{ ucfirst($priority) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-2 block text-xs uppercase tracking-wider text-emerald-700">Tag</label>
                    <select data-issue-tag class="w-full rounded-md border border-emerald-200 bg-white px-4 py-3 text-slate-900">
                        <option value="">All</option>
                        @foreach ($tags as $tag)
                            <option value="{{ $tag->id }}">{{ \Illuminate\Support\Str::ucfirst($tag->name) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex items-end gap-3">
                <a href="{{ route('issue-tracker.issues.index') }}" class="rounded-md border border-slate-200 px-4 py-3 text-sm text-slate-700 hover:bg-slate-50">Reset</a>
                <a href="{{ route('issue-tracker.issues.create') }}" class="btn-primary">
                    New Issue
                </a>
            </div>
        </div>
    </div>

    <div class="surface overflow-hidden rounded-md">
        <table class="display js-data-table issue-table w-full" data-datatable>
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Issue</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Project</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Status</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Priority</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Comments</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($issues as $issue)
                    <tr
                        class="border-t border-slate-200"
                        data-issue-row
                        data-status="{{ $issue->status }}"
                        data-priority="{{ $issue->priority }}"
                        data-tag-ids="{{ $issue->tags->pluck('id')->implode(',') }}"
                    >
                        <td class="px-4 py-4">
                            <div class="font-semibold text-slate-900">{{ $issue->title }}</div>
                            <div class="mt-1 text-sm text-slate-600">{{ \Illuminate\Support\Str::limit($issue->description, 90) }}</div>
                            <div class="mt-3 flex flex-wrap gap-2">
                                @foreach ($issue->tags as $tag)
                                    <span class="pill border border-slate-200" style="background-color: {{ $tag->color ?? '#0f172a' }}18; color: {{ $tag->color ?? '#0f172a' }};">{{ \Illuminate\Support\Str::ucfirst($tag->name) }}</span>
                                @endforeach
                            </div>
                        </td>
                        <td class="px-4 py-4 text-sm text-slate-700">{{ $issue->project->name }}</td>
                        <td class="px-4 py-4">
                            <span class="pill {{ $issue->status === 'closed' ? 'bg-emerald-100 text-emerald-700' : ($issue->status === 'in_progress' ? 'bg-amber-100 text-amber-700' : 'bg-cyan-100 text-cyan-700') }}">{{ $issue->statusLabel() }}</span>
                        </td>
                        <td class="px-4 py-4">
                            <span class="pill {{ $issue->priority === 'high' ? 'bg-rose-100 text-rose-700' : ($issue->priority === 'medium' ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-700') }}">{{ $issue->priorityLabel() }}</span>
                        </td>
                        <td class="px-4 py-4">
                            <span class="pill bg-slate-100 text-slate-700">{{ $issue->comments_count }} comments</span>
                        </td>
                        <td class="px-4 py-4">
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('issue-tracker.issues.show', $issue) }}" class="btn-secondary px-3 py-2">View</a>
                                <a href="{{ route('issue-tracker.issues.edit', $issue) }}" class="btn-secondary px-3 py-2">Edit</a>
                                <form action="{{ route('issue-tracker.issues.destroy', $issue) }}" method="POST" onsubmit="return confirm('Delete this issue?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn-danger px-3 py-2">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

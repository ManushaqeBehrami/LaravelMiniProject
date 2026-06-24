@extends('layouts.app')

@section('title', $project->name)
@section('heading', $project->name)

@section('content')
    <div class="grid gap-6 xl:grid-cols-[1.4fr_1fr]">
        <section class="surface rounded-lg p-6">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <p class="text-sm uppercase tracking-[0.25em] text-cyan-700">Project Overview</p>
                    <p class="mt-3 text-slate-600">{{ $project->description }}</p>
                </div>
                @if (auth()->id() === $project->owner_id)
                    <a href="{{ route('issue-tracker.projects.edit', $project) }}" class="rounded-md border border-slate-200 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Edit</a>
                @endif
            </div>

            <div class="mt-6 grid gap-4 sm:grid-cols-3">
                <div class="rounded-md bg-slate-50 p-4">
                    <p class="text-xs uppercase tracking-wider text-slate-500">Owner</p>
                    <p class="mt-2 text-slate-900">{{ $project->owner?->name ?? 'Unknown' }}</p>
                </div>
                <div class="rounded-md bg-cyan-50 p-4">
                    <p class="text-xs uppercase tracking-wider text-cyan-700">Start</p>
                    <p class="mt-2 text-slate-900">{{ $project->start_date?->format('M d, Y') ?? 'Not set' }}</p>
                </div>
                <div class="rounded-md bg-amber-50 p-4">
                    <p class="text-xs uppercase tracking-wider text-amber-700">Deadline</p>
                    <p class="mt-2 text-slate-900">{{ $project->deadline?->format('M d, Y') ?? 'Not set' }}</p>
                </div>
            </div>
        </section>

        <section class="surface rounded-lg p-6">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-slate-900">Issues</h2>
                <a href="{{ route('issue-tracker.issues.create', ['project_id' => $project->id]) }}" class="btn-primary px-4 py-2">Add Issue</a>
            </div>

            <div class="mt-5 space-y-3">
                @forelse ($project->issues as $issue)
                    <a href="{{ route('issue-tracker.issues.show', $issue) }}" class="block rounded-md border border-slate-200 bg-slate-50 p-4 hover:bg-white">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="font-semibold text-slate-900">{{ $issue->title }}</p>
                                <p class="mt-1 text-sm text-slate-600">{{ \Illuminate\Support\Str::limit($issue->description, 110) }}</p>
                            </div>
                            <span class="pill {{ $issue->status === 'closed' ? 'bg-emerald-100 text-emerald-700' : ($issue->status === 'in_progress' ? 'bg-amber-100 text-amber-700' : 'bg-cyan-100 text-cyan-700') }}">
                                {{ $issue->statusLabel() }}
                            </span>
                        </div>
                    </a>
                @empty
                    <p class="rounded-md border border-dashed border-slate-200 bg-slate-50 p-4 text-sm text-slate-600">No issues yet.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection

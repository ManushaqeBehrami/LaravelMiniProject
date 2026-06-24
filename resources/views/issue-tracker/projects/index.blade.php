@extends('layouts.app')

@section('title', 'Projects')
@section('heading', 'Projects')

@section('content')
    <div class="surface-soft overflow-hidden rounded-md p-5">
        <div class="flex items-center justify-between gap-4">
            <div>
                <div class="inline-flex rounded-md bg-sky-100 px-3 py-1 text-xs font-semibold uppercase tracking-[0.35em] text-sky-700">Projects</div>
                <p class="mt-3 text-sm text-slate-600">Track the work that holds the team together.</p>
            </div>
            <a href="{{ route('issue-tracker.projects.create') }}" class="btn-primary">
                New Project
            </a>
        </div>
    </div>

    <div class="surface overflow-hidden rounded-md">
        <table class="display js-data-table issue-table w-full" data-datatable>
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Name</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Issues</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Start</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Deadline</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($projects as $project)
                    <tr class="border-t border-slate-200">
                        <td class="px-4 py-4">
                            <div class="font-semibold text-slate-900">{{ $project->name }}</div>
                            <div class="mt-1 text-sm text-slate-600">{{ $project->description }}</div>
                        </td>
                        <td class="px-4 py-4">
                            <span class="pill bg-emerald-100 text-emerald-700">{{ $project->issues_count }} issues</span>
                        </td>
                        <td class="px-4 py-4 text-sm text-slate-700">{{ $project->start_date?->format('M d, Y') ?? 'Not set' }}</td>
                        <td class="px-4 py-4 text-sm text-slate-700">{{ $project->deadline?->format('M d, Y') ?? 'Not set' }}</td>
                        <td class="px-4 py-4">
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('issue-tracker.projects.show', $project) }}" class="btn-secondary px-3 py-2">View</a>
                                <a href="{{ route('issue-tracker.projects.edit', $project) }}" class="btn-secondary px-3 py-2">Edit</a>
                                <form action="{{ route('issue-tracker.projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Delete this project?')">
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

    <div class="pt-2">
        {{ $projects->links() }}
    </div>
@endsection

@extends('layouts.app')

@section('title', 'Edit Project')
@section('heading', 'Edit Project')

@section('content')
    <div class="surface rounded-lg p-6">
        <form action="{{ route('issue-tracker.projects.update', $project) }}" method="POST" class="grid gap-5">
            @csrf
            @method('PUT')
            @include('issue-tracker.projects._form', ['project' => $project])
            <div class="flex justify-end gap-3">
                <a href="{{ route('issue-tracker.projects.show', $project) }}" class="rounded-2xl border border-slate-200 px-4 py-3 text-sm text-slate-700 hover:bg-slate-50">Cancel</a>
                <button class="btn-primary">Update Project</button>
            </div>
        </form>
    </div>
@endsection

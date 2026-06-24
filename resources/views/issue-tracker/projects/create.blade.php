@extends('layouts.app')

@section('title', 'Create Project')
@section('heading', 'Create Project')

@section('content')
    <div class="surface rounded-lg p-6">
        <form action="{{ route('issue-tracker.projects.store') }}" method="POST" class="grid gap-5">
            @csrf
            @include('issue-tracker.projects._form')
            <div class="flex justify-end gap-3">
                <a href="{{ route('issue-tracker.projects.index') }}" class="rounded-2xl border border-slate-200 px-4 py-3 text-sm text-slate-700 hover:bg-slate-50">Cancel</a>
                <button class="btn-primary">Save Project</button>
            </div>
        </form>
    </div>
@endsection

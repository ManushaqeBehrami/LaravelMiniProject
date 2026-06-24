@extends('layouts.app')

@section('title', 'Create Issue')
@section('heading', 'Create Issue')

@section('content')
    <div class="surface rounded-lg p-6">
        <form action="{{ route('issue-tracker.issues.store') }}" method="POST" class="grid gap-5">
            @csrf
            @include('issue-tracker.issues._form')
            <div class="flex justify-end gap-3">
                <a href="{{ route('issue-tracker.issues.index') }}" class="rounded-2xl border border-slate-200 px-4 py-3 text-sm text-slate-700 hover:bg-slate-50">Cancel</a>
                <button class="btn-primary">Save Issue</button>
            </div>
        </form>
    </div>
@endsection

@extends('layouts.app')

@section('title', 'Tags')
@section('heading', 'Tags')

@section('content')
    <div class="grid gap-6 xl:grid-cols-[0.75fr_1.25fr]">
        <section class="surface rounded-lg p-6">
            <h2 class="text-lg font-semibold text-slate-900">Create Tag</h2>
            <form action="{{ route('issue-tracker.tags.store') }}" method="POST" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700" for="name">Name</label>
                    <input id="name" name="name" required class="w-full rounded-md border border-slate-200 bg-white px-4 py-3 text-slate-900">
                    @error('name') <p class="mt-2 text-sm text-red-300">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700" for="color">Color</label>
                    <input id="color" name="color" placeholder="#38bdf8" class="w-full rounded-md border border-slate-200 bg-white px-4 py-3 text-slate-900">
                    @error('color') <p class="mt-2 text-sm text-red-300">{{ $message }}</p> @enderror
                </div>
                <button class="btn-primary">Save Tag</button>
            </form>
        </section>

        <section class="surface rounded-lg p-6">
            <h2 class="text-lg font-semibold text-slate-900">Existing Tags</h2>
            <table class="display js-data-table mt-5 w-full" data-datatable>
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Name</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Color</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tags as $tag)
                        <tr class="border-t border-slate-200">
                            <td class="px-4 py-4 font-semibold text-slate-900">{{ \Illuminate\Support\Str::ucfirst($tag->name) }}</td>
                            <td class="px-4 py-4">
                                <span class="pill border border-slate-200" style="background-color: {{ $tag->color ?? '#0f172a' }}18; color: {{ $tag->color ?? '#0f172a' }};">{{ $tag->color ?? 'no color' }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-5">{{ $tags->links() }}</div>
        </section>
    </div>
@endsection

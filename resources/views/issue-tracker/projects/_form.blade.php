@php($project = $project ?? null)
<div>
    <label class="mb-2 block text-sm font-medium text-slate-700" for="name">Name</label>
    <input id="name" name="name" value="{{ old('name', $project->name ?? '') }}" required class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-slate-900">
    @error('name') <p class="mt-2 text-sm text-red-300">{{ $message }}</p> @enderror
</div>

<div>
    <label class="mb-2 block text-sm font-medium text-slate-700" for="description">Description</label>
    <textarea id="description" name="description" rows="4" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-slate-900">{{ old('description', $project->description ?? '') }}</textarea>
    @error('description') <p class="mt-2 text-sm text-red-300">{{ $message }}</p> @enderror
</div>

<div class="grid gap-4 md:grid-cols-2">
    <div>
        <label class="mb-2 block text-sm font-medium text-slate-700" for="start_date">Start Date</label>
        <input id="start_date" name="start_date" type="date" value="{{ old('start_date', optional($project->start_date ?? null)->format('Y-m-d')) }}" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-slate-900">
        @error('start_date') <p class="mt-2 text-sm text-red-300">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="mb-2 block text-sm font-medium text-slate-700" for="deadline">Deadline</label>
        <input id="deadline" name="deadline" type="date" value="{{ old('deadline', optional($project->deadline ?? null)->format('Y-m-d')) }}" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-slate-900">
        @error('deadline') <p class="mt-2 text-sm text-red-300">{{ $message }}</p> @enderror
    </div>
</div>

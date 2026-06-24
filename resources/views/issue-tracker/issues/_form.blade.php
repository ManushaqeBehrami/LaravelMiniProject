@php($issue = $issue ?? null)
<div class="grid gap-4 md:grid-cols-2">
    <div>
        <label class="mb-2 block text-sm font-medium text-slate-700" for="project_id">Project</label>
        <select id="project_id" name="project_id" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-slate-900">
            <option value="">Select a project</option>
            @foreach ($projects as $project)
                <option value="{{ $project->id }}" @selected((string) old('project_id', $issue->project_id ?? request('project_id')) === (string) $project->id)>{{ $project->name }}</option>
            @endforeach
        </select>
        @error('project_id') <p class="mt-2 text-sm text-red-300">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="mb-2 block text-sm font-medium text-slate-700" for="due_date">Due Date</label>
        <input id="due_date" name="due_date" type="date" value="{{ old('due_date', optional($issue->due_date ?? null)->format('Y-m-d')) }}" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-slate-900">
        @error('due_date') <p class="mt-2 text-sm text-red-300">{{ $message }}</p> @enderror
    </div>
</div>

<div>
    <label class="mb-2 block text-sm font-medium text-slate-700" for="title">Title</label>
    <input id="title" name="title" value="{{ old('title', $issue->title ?? '') }}" required class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-slate-900">
    @error('title') <p class="mt-2 text-sm text-red-300">{{ $message }}</p> @enderror
</div>

<div>
    <label class="mb-2 block text-sm font-medium text-slate-700" for="description">Description</label>
    <textarea id="description" name="description" rows="4" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-slate-900">{{ old('description', $issue->description ?? '') }}</textarea>
    @error('description') <p class="mt-2 text-sm text-red-300">{{ $message }}</p> @enderror
</div>

<div class="grid gap-4 md:grid-cols-2">
    <div>
        <label class="mb-2 block text-sm font-medium text-slate-700" for="status">Status</label>
        <select id="status" name="status" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-slate-900">
            @foreach (['open', 'in_progress', 'closed'] as $status)
                <option value="{{ $status }}" @selected(old('status', $issue->status ?? 'open') === $status)>{{ __('issue-tracker.statuses.' . $status) }}</option>
            @endforeach
        </select>
        @error('status') <p class="mt-2 text-sm text-red-300">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="mb-2 block text-sm font-medium text-slate-700" for="priority">Priority</label>
        <select id="priority" name="priority" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-slate-900">
            @foreach (['low', 'medium', 'high'] as $priority)
                <option value="{{ $priority }}" @selected(old('priority', $issue->priority ?? 'medium') === $priority)>{{ ucfirst($priority) }}</option>
            @endforeach
        </select>
        @error('priority') <p class="mt-2 text-sm text-red-300">{{ $message }}</p> @enderror
    </div>
</div>

<div>
    <label class="mb-2 block text-sm font-medium text-slate-700">Tags</label>
    <div class="flex flex-wrap gap-2">
        @foreach ($tags as $tag)
            <label class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                <input type="checkbox" name="tags[]" value="{{ $tag->id }}" @checked(collect(old('tags', $issue->tags->pluck('id')->all() ?? []))->contains($tag->id))>
                <span>{{ $tag->name }}</span>
            </label>
        @endforeach
    </div>
    @error('tags') <p class="mt-2 text-sm text-red-300">{{ $message }}</p> @enderror
</div>

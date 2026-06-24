<div class="flex flex-wrap gap-2">
    @forelse ($issue->tags as $tag)
        <span class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-3 py-2 text-sm font-medium" style="background-color: {{ $tag->color ?? '#0f172a' }}18; color: {{ $tag->color ?? '#0f172a' }};">
            {{ \Illuminate\Support\Str::ucfirst($tag->name) }}
            <button type="button"
                class="rounded-full bg-white/70 px-2 py-0.5 text-xs text-slate-700 hover:bg-white"
                data-tag-action="detach"
                data-issue-id="{{ $issue->id }}"
                data-tag-id="{{ $tag->id }}"
                data-url="{{ route('issue-tracker.issues.tags.destroy', [$issue, $tag]) }}">
                x
            </button>
        </span>
    @empty
        <p class="text-sm text-slate-500">No tags attached.</p>
    @endforelse
</div>

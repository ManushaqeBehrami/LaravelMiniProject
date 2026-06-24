@foreach ($availableTags as $tag)
    <button type="button"
        class="rounded-full border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700 hover:bg-slate-50"
        data-tag-action="attach"
        data-issue-id="{{ $issue->id }}"
        data-tag-id="{{ $tag->id }}"
        data-url="{{ route('issue-tracker.issues.tags.store', [$issue, $tag]) }}">
        + {{ \Illuminate\Support\Str::ucfirst($tag->name) }}
    </button>
@endforeach

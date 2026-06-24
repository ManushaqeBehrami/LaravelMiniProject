<div class="space-y-3">
    @foreach ($comments as $comment)
        @include('issue-tracker.comments._item', ['comment' => $comment])
    @endforeach
</div>

@if ($comments->hasPages())
    <div class="mt-4 flex flex-wrap gap-2">
        @if ($comments->onFirstPage() === false)
            <button type="button" class="rounded-2xl border border-slate-200 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50" data-comments-page data-comments-url="{{ $comments->previousPageUrl() }}">Previous</button>
        @endif

        @if ($comments->hasMorePages())
            <button type="button" class="rounded-2xl border border-slate-200 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50" data-comments-page data-comments-url="{{ $comments->nextPageUrl() }}">Next</button>
        @endif
    </div>
@endif

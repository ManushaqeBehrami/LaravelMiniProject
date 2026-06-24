<article class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
    <div class="flex items-center justify-between gap-2">
        <h4 class="font-semibold text-slate-900">{{ $comment->author_name }}</h4>
        <span class="text-xs uppercase tracking-wider text-slate-500">{{ $comment->created_at?->diffForHumans() }}</span>
    </div>
    <p class="mt-3 whitespace-pre-line text-sm text-slate-600">{{ $comment->body }}</p>
</article>
